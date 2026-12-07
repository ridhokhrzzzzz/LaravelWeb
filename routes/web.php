<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BoutiqueProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LogoController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/galeri/{portfolio}', [GalleryController::class, 'show'])->name('gallery.show');
Route::get('/tentang-alya', [HomeController::class, 'about'])->name('about');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function (): void {
        Route::get('/', fn () => redirect()->route('admin.portfolios.index'))->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/portfolios/trash', [PortfolioController::class, 'trash'])->name('portfolios.trash');
        Route::patch('/portfolios/{portfolioId}/restore', [PortfolioController::class, 'restore'])->name('portfolios.restore');
        Route::delete('/portfolios/{portfolioId}/force-delete', [PortfolioController::class, 'forceDelete'])->name('portfolios.force-delete');
        Route::resource('portfolios', PortfolioController::class)->except(['show']);

        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
        Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
        Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');
        Route::post('/logo', [LogoController::class, 'update'])->name('logo.update');
        Route::delete('/logo', [LogoController::class, 'destroy'])->name('logo.destroy');

        Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');

        Route::get('/boutique-profile', [BoutiqueProfileController::class, 'edit'])->name('boutique-profile.edit');
        Route::put('/boutique-profile', [BoutiqueProfileController::class, 'update'])->name('boutique-profile.update');

        Route::middleware('superadmin')->group(function (): void {
            Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
            Route::get('/users', [UserController::class, 'index'])->name('users.index');
            Route::post('/users', [UserController::class, 'store'])->name('users.store');
            Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
            Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        });
    });
});
