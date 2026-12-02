<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Filament\Resources\NewsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Services\NewsStatistics;
use App\Services\NewsWorkbook;
use App\Support\NewsDateRange;
use Morilog\Jalali\Jalalian;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListNews extends ListRecords
{
    protected static string $resource = NewsResource::class;

    protected static string $view = 'filament.resources.news.list-news';

    public string $fromMonth = '';
    public string $untilMonth = '';

    public function mount(): void
    {
        parent::mount();
        $this->fromMonth = $this->untilMonth = Jalalian::fromCarbon(now())->format('Y/m');
    }

    public function downloadReport(string $kind): ?StreamedResponse
    {
        abort_unless(NewsResource::canViewAny() && ($kind === 'details' || ($kind === 'daily' && $this->canViewNewsStatistics())), 403);
        $this->resetValidation();
        foreach (['fromMonth', 'untilMonth'] as $field) {
            try {
                $months[$field] = NewsDateRange::parse(trim($this->{$field}).'/01');
            } catch (\InvalidArgumentException) {
                $this->addError($field, 'ماه را به شکل ۱۴۰۵/۰۷ انتخاب یا وارد کنید.');
                return null;
            }
        }
        if ($months['fromMonth']->gt($months['untilMonth'])) {
            $this->addError('untilMonth', 'ماه پایان باید برابر یا بعد از ماه آغاز باشد.');
            return null;
        }

        $until = $months['untilMonth']->copy()->addDays(Jalalian::fromCarbon($months['untilMonth'])->getMonthDays());
        $query = NewsResource::getEloquentQuery()->publiclyVisible()
            ->where('published_at', '>=', $months['fromMonth'])->where('published_at', '<', $until);
        $range = implode('_', array_map(fn ($month) => Jalalian::fromCarbon($month)->format('Y-m'), $months));

        return response()->streamDownload(fn () => (new NewsWorkbook)->write($query, $kind, $months['fromMonth'], $until),
            "news-{$kind}-{$range}.xlsx", ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    public function applyTableFilters(): void
    {
        $this->getTableFiltersForm()->getState();

        parent::applyTableFilters();
    }

    public function getNewsStatistics(): array
    {
        abort_unless($this->canViewNewsStatistics(), 403);

        $statistics = app(NewsStatistics::class);

        return [
            'overview' => $statistics->summarize(static::getResource()::getEloquentQuery()),
            'filtered' => $statistics->summarize($this->getFilteredTableQuery()),
        ];
    }

    public function canViewNewsStatistics(): bool
    {
        return auth()->user()?->hasRole('Admin') === true
            && static::getResource()::canViewAny();
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
