<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Support\ShortLink;
use Illuminate\Http\RedirectResponse;

/**
 * مسیر لینک کوتاه خبر:  /short/{code}
 *
 * هم کدهای جدید (کد خبر، مثل 20261031124151) و هم کدهای ۵ کاراکتری
 * سایت قبلی (مثل eqYkB) از همین مسیر باز می‌شوند و به صفحه‌ی اصلی خبر
 * هدایت می‌شوند.
 */
class ShortLinkController extends Controller
{
    public function __invoke(string $code): RedirectResponse
    {
        $code = ShortLink::normalizeCode($code);

        abort_if($code === null, 404);

        $query = News::query()->publiclyVisible()->select(['id', 'slug', 'news_code', 'short_link']);
        $matches = static fn (News $news) => $news->news_code === $code
            || ShortLink::codeFromUrl($news->short_link) === $code;

        $news = (clone $query)->where(function ($query) use ($code) {
            $query->where('news_code', $code)
                ->orWhereIn('short_link', [
                    $code, ShortLink::path($code), ShortLink::make($code),
                    'https://asreatrak.ir/short/' . $code,
                ]);
        })->get()->first($matches);

        if (! $news) {
            $news = $query->where('short_link', 'like', '%' . ShortLink::path($code) . '%')
                ->cursor()->first($matches);
        }

        abort_unless($news, 404);

        return redirect()->to($news->detailUrl(), 301);
    }
}
