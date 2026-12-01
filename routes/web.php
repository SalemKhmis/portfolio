<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SitemapController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $supported = array_keys(config('portfolio.locales', ['en' => []]));
    $default = config('portfolio.default_locale', 'en');
    $preferred = $request->session()->get('locale');

    $target = is_string($preferred) && in_array($preferred, $supported, true)
        ? $preferred
        : $default;

    return redirect()->route('portfolio.home', ['locale' => $target]);
})->name('root');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::prefix('{locale}')
    ->whereIn('locale', array_keys(config('portfolio.locales', ['en' => [], 'fr' => [], 'ar' => []])))
    ->group(function () {
        Route::get('/', [PortfolioController::class, 'home'])->name('portfolio.home');
        Route::get('/about', [PortfolioController::class, 'about'])->name('portfolio.about');
        Route::get('/experience', [PortfolioController::class, 'experience'])->name('portfolio.experience');
        Route::get('/portfolio', [PortfolioController::class, 'work'])->name('portfolio.work');
        Route::get('/process', [PortfolioController::class, 'process'])->name('portfolio.process');
        Route::get('/teaching', [PortfolioController::class, 'teaching'])->name('portfolio.teaching');
        Route::get('/production', [PortfolioController::class, 'production'])->name('portfolio.production');
        Route::get('/contact', [PortfolioController::class, 'contact'])->name('portfolio.contact');
        Route::post('/contact', [ContactController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('portfolio.contact.submit');
    });
