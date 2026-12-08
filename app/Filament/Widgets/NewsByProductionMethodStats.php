<?php

namespace App\Filament\Widgets;

use App\Models\News;
use Illuminate\Support\Facades\Cache;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class NewsByProductionMethodStats extends BaseWidget
{
    protected static ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $counts = Cache::remember('admin.news.counts.production_method', 30, fn () => News::query()
            ->toBase()
            ->selectRaw('production_method, COUNT(*) as total')
            ->groupBy('production_method')
            ->pluck('total', 'production_method')
            ->all());

        return [
            Stat::make('تولیدی', $counts['تولیدی'] ?? 0)
                ->description('محتوای اختصاصی و تالیفی')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('success'),

            Stat::make('پوششی', $counts['پوششی'] ?? 0)
                ->description('پوشش رویدادها و جلسات')
                ->descriptionIcon('heroicon-m-camera')
                ->color('info'),

            Stat::make('دریافتی', $counts['دریافتی'] ?? 0)
                ->description('ارسالی از روابط عمومی‌ها/مخاطبان')
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color('warning'),

            Stat::make('بازنشری', $counts['بازنشری'] ?? 0)
                ->description('نقل از سایر خبرگزاری‌ها')
                ->descriptionIcon('heroicon-m-arrow-path-rounded-square')
                ->color('gray'),
        ];
    }
}
