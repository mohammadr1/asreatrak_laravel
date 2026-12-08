<?php

namespace App\Filament\Widgets;

use App\Models\News;
use Illuminate\Support\Facades\Cache;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class NewsStatusStats extends BaseWidget
{
    protected static ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $counts = Cache::remember('admin.news.counts.status', 30, fn () => News::query()
            ->toBase()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all());

        return [
            Stat::make('منتشر شده', $counts['published'] ?? 0)
                ->description('اخبار فعال روی سایت')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),

            Stat::make('در انتظار بررسی', $counts['pending'] ?? 0)
                ->description('نیاز به تایید سردبیر')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('زمان‌بندی شده', $counts['scheduled'] ?? 0)
                ->description('انتشار خودکار در آینده')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),

            Stat::make('پیش‌نویس', $counts['draft'] ?? 0)
                ->description('اخبار تکمیل‌نشده')
                ->descriptionIcon('heroicon-m-pencil-square')
                ->color('gray'),

            Stat::make('تایید شده', $counts['approved'] ?? 0)
                ->description('تایید نهایی، آماده نشر')
                ->descriptionIcon('heroicon-m-hand-thumb-up')
                ->color('primary'),

            Stat::make('رد شده', $counts['rejected'] ?? 0)
                ->description('عدم تایید سردبیری')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),
        ];
    }
}
