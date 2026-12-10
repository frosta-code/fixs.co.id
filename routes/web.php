<?php

use Illuminate\Support\Facades\Route;

// Frontend Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;

// Admin CMS Controllers
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MenuManagerController as AdminMenuManagerController;
use App\Http\Controllers\Admin\PageContentController as AdminPageContentController;
use App\Http\Controllers\Admin\ServiceManagerController as AdminServiceManagerController;
use App\Http\Controllers\Admin\BlogManagerController as AdminBlogManagerController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;

/*
|--------------------------------------------------------------------------
| Public Frontend Routes (1:1 Layout & Broken Links Fixed)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Blog & Single Post
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/single-post', [BlogController::class, 'singlePost'])->name('blog.single-post');

// Contact Us & Inquiries
Route::get('/contact-us', [ContactController::class, 'index'])->name('contact');
Route::get('/contact', [ContactController::class, 'index']);
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');
Route::post('/contact/submit', [ContactController::class, 'send'])->name('contact.submit');
Route::post('/newsletter/subscribe', [ContactController::class, 'newsletter'])->name('newsletter.subscribe');

// Multi-Language Locale Switcher
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
        app()->setLocale($locale);
    }
    return back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| Admin CMS Routes (Authentication & Full Site Management)
|--------------------------------------------------------------------------
*/

// Admin Guest / Auth
Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware('auth')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('index');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Dynamic Nested Menu Builder
        Route::resource('menu', AdminMenuManagerController::class)->except(['create', 'show', 'edit']);

        // Page Content & Copywriting Editor
        Route::get('/pages', [AdminPageContentController::class, 'index'])->name('pages.index');
        Route::post('/pages/hero', [AdminPageContentController::class, 'updateHero'])->name('pages.hero');
        Route::post('/pages/overview', [AdminPageContentController::class, 'updateOverview'])->name('pages.overview');

        // Services CRUD
        Route::resource('services', AdminServiceManagerController::class)->except(['show']);

        // Blog CRUD
        Route::resource('blog', AdminBlogManagerController::class)->except(['show']);

        // Contact Inquiries Inbox
        Route::get('/inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/inquiries/{id}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
        Route::delete('/inquiries/{id}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');

        // General Site Settings
        Route::get('/settings', [AdminSiteSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [AdminSiteSettingController::class, 'update'])->name('settings.update');
    });
});
