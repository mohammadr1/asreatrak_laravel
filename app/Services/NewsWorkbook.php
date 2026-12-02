<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\ReportType;
use Illuminate\Database\Eloquent\Builder;
use Morilog\Jalali\Jalalian;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Entity\SheetView;
use OpenSpout\Writer\XLSX\Writer;

class NewsWorkbook
{
    private const TYPES = ['خبرتولیدی', 'پوششی', 'دریافتی', 'یادداشت', 'گزارش', 'میزگرد', 'گفتگوی تفصیلی',
        'مصاحبه تحلیلی', 'گزارش تصویری', 'فیلم تدوین شده', 'فیلم موبایلی', 'خبربازنشری', 'مصاحبه خبری'];

    public function write(Builder $query, string $kind, Carbon $from, Carbon $until): void
    {
        $details = $kind === 'details';
        $writer = new Writer;
        $writer->openToFile('php://output');
        try {
            $sheet = $writer->getCurrentSheet();
            $sheet->setName($details ? 'فهرست اخبار' : 'آمار روزانه');
            $sheet->setSheetView((new SheetView)->setRightToLeft(true)->setFreezeRow(2));
            $headers = $details ? ['عنوان خبر', 'نوع خبر', 'نام نویسنده', 'تاریخ انتشار', 'لینک کوتاه خبر'] : ['تاریخ', ...self::TYPES, 'جمع'];
            $sheet->setColumnWidthForRange(20, 1, count($headers));
            if ($details) {
                $sheet->setColumnWidth(60, 1, 5);
            }
            $writer->addRow(Row::fromValues($headers, (new Style)->setFontBold()));
            if ($details) {
                foreach ($query->with(['reporter', 'reportType'])->orderBy('published_at')->orderBy('id')->lazy() as $news) {
                    $writer->addRow(Row::fromValues([$news->title, $news->reportType?->name, $news->reporter?->name,
                        $news->jalali_published_at, $news->short_url]));
                }
            } else {
                $typeNames = ReportType::pluck('name', 'id');
                $rows = $query->selectRaw('DATE(news.published_at) as day, news.report_type, COUNT(*) as amount')
                    ->groupByRaw('DATE(news.published_at), news.report_type')->toBase()->get()->groupBy('day');
                for ($day = $from->copy(); $day->lt($until); $day->addDay()) {
                    $counts = array_fill_keys(self::TYPES, 0);
                    foreach ($rows->get($day->toDateString(), []) as $row) {
                        $type = $typeNames->get($row->report_type);
                        $type = $type === 'بازنشر' ? 'خبربازنشری' : $type;
                        if (isset($counts[$type])) {
                            $counts[$type] += (int) $row->amount;
                        }
                    }
                    $writer->addRow(Row::fromValues([Jalalian::fromCarbon($day)->format('Y/m/d'), ...array_values($counts), array_sum($counts)]));
                }
            }
        } finally {
            $writer->close();
        }
    }
}
