<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\NewsController;
use App\Http\Controllers\Customer\ShortLinkController;
use App\Http\Controllers\Customer\CategoryController;
use App\Http\Controllers\customer\CommentController;
use App\Http\Controllers\Customer\TagController;
use App\Http\Controllers\Customer\RayanController;


// صفحه اصلی سایت
Route::get('/', [HomeController::class, 'home'])->name('Customer.home');

// لینک کوتاه خبر: /short/{کد خبر یا کد ۵ کاراکتری خبرهای قدیمی}
Route::get('/short/{code}', ShortLinkController::class)
    ->where('code', '[A-Za-z0-9_-]{1,64}')
    ->name('short.show');

Route::get('/story/{news:slug}', [NewsController::class, 'show'])->name('story.show');
Route::get('/sitemap.xml', [NewsController::class, 'sitemap'])->name('news.sitemap');

Route::prefix('news')->group(function () {

    // Route::get('/', [NewsController::class, 'index'])->name('news.index');

    Route::get('/archive', [NewsController::class, 'archive'])->name('news.archive');
    
    Route::get('/{news:slug}', [NewsController::class, 'show'])->name('news.show');

    Route::get('/news-preview/{news}', [NewsController::class, 'preview'])
        ->middleware('auth')
        ->name('news.preview');
        
    });
Route::get('/category/{category:slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/disigner_name', [CategoryController::class, 'show']);

Route::get('/tag/{slug}', [TagController::class, 'show'])->name('tag.show');
// Route::get('/', function () {
//     return view('welcome');
// });


Route::post('/news/{news:slug}/comments', [CommentController::class, 'store'])
    ->middleware('throttle:5,10')   // هر IP حداکثر ۵ نظر در ۱۰ دقیقه
    ->name('comments.store');




    
Route::get('/rayan', [RayanController::class, 'index'])->name('rayan');
// Route::post('/rayan', [RayanController::class, 'contact'])->middleware('throttle:5,10')->name('rayan.contact');
