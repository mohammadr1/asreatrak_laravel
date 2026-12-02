<x-filament-panels::page class="fi-resource-list-records-page news-dashboard">
    <link rel="stylesheet" href="{{ asset('assets/css/admin-news.css') }}?v={{ filemtime(public_path('assets/css/admin-news.css')) }}">

    <x-filament::section collapsible collapsed>
        <x-slot name="heading">گزارش اکسل اخبار</x-slot>
        <x-slot name="description">بازهٔ انتشار خبرها را به ماه شمسی انتخاب کنید. هر دو ماه در گزارش محاسبه می‌شوند.</x-slot>
        <div class="flex flex-wrap items-start gap-4">
            @foreach (['fromMonth' => 'از ماه', 'untilMonth' => 'تا ماه'] as $field => $label)
                <div>
                    <label for="report-{{ $field }}">{{ $label }}</label>
                    <x-filament::input.wrapper>
                        <x-filament::input id="report-{{ $field }}" wire:model="{{ $field }}" list="news-report-months" dir="ltr" placeholder="۱۴۰۵/۰۷" />
                    </x-filament::input.wrapper>
                    @error($field)<p class="text-sm text-danger-600" role="alert">{{ $message }}</p>@enderror
                </div>
            @endforeach
            <datalist id="news-report-months">
                @php($month = \Morilog\Jalali\Jalalian::fromCarbon(now())->getFirstDayOfMonth())
                @for ($index = 0; $index < 36; $index++)
                    <option value="{{ $month->format('Y/m') }}">{{ $month->format('F Y') }}</option>
                    @php($month = $month->subMonths(1))
                @endfor
            </datalist>
        </div>
        <div class="mt-4 flex flex-wrap gap-3">
            <x-filament::button wire:click="downloadReport('details')" wire:loading.attr="disabled">دانلود فهرست اخبار</x-filament::button>
            @if ($this->canViewNewsStatistics())
                <x-filament::button color="gray" wire:click="downloadReport('daily')" wire:loading.attr="disabled">دانلود آمار روزانه</x-filament::button>
            @endif
        </div>
    </x-filament::section>

    @if($this->canViewNewsStatistics())
        @php($statistics = $this->getNewsStatistics())

        @include('filament.resources.news.statistics', [
            'statistics' => $statistics['overview'],
            'id' => 'news-overview',
            'title' => 'نمای کلی تحریریه',
            'description' => 'آمار تمام اخبار قابل دسترسی شما؛ مستقل از جستجو و فیلترها.',
            'filtered' => false,
        ])
    @endif

    <div class="news-dashboard-table">
        <p class="news-filter-help">فیلترها هم‌زمان اعمال می‌شوند. بدون انتخاب ساعت، کل روز لحاظ می‌شود؛ با انتخاب ساعت، بازه تا پایان دقیقه انتخاب‌شده محاسبه می‌شود.</p>
        <x-filament-panels::resources.tabs />
        {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::RESOURCE_PAGES_LIST_RECORDS_TABLE_BEFORE, scopes: $this->getRenderHookScopes()) }}
        {{ $this->table }}
        {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::RESOURCE_PAGES_LIST_RECORDS_TABLE_AFTER, scopes: $this->getRenderHookScopes()) }}
    </div>

    @if($this->canViewNewsStatistics())
        @include('filament.resources.news.statistics', [
            'statistics' => $statistics['filtered'],
            'id' => 'news-filtered',
            'title' => 'گزارش نتایج انتخاب‌شده',
            'description' => 'آمار تمام نتایج جستجو و فیلترهای اعمال‌شده، در همه صفحات جدول.',
            'filtered' => true,
        ])
    @endif
</x-filament-panels::page>
