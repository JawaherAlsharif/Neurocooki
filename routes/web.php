<?php

use App\Http\Controllers\Account;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SponsorshipController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/lang/{locale}', LocaleController::class)->name('locale');
Route::post('/sponsorships', [SponsorshipController::class, 'store'])->middleware('throttle:10,1')->name('sponsorships.store');

// sign in / sign up
Route::middleware('guest')->group(function () {
    Route::get('/login', [Auth\LoginController::class, 'create'])->name('login');
    Route::post('/login', [Auth\LoginController::class, 'store'])->middleware('throttle:10,1');
    Route::get('/login/code', [Auth\LoginController::class, 'code'])->name('login.code');
    Route::post('/login/code', [Auth\LoginController::class, 'confirm'])->middleware('throttle:10,1');
    Route::post('/login/code/resend', [Auth\LoginController::class, 'resend'])->middleware('throttle:3,1')->name('login.resend');
    Route::get('/register', [Auth\RegisterController::class, 'create'])->name('register');
    Route::post('/register', [Auth\RegisterController::class, 'store'])->middleware('throttle:5,1');
    Route::get('/forgot-password', [Auth\PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [Auth\PasswordResetController::class, 'email'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/reset-password/{token}', [Auth\PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [Auth\PasswordResetController::class, 'update'])->middleware('throttle:5,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [Auth\LoginController::class, 'destroy'])->name('logout');
    Route::get('/verify-email', [Auth\VerifyEmailController::class, 'notice'])->name('verification.notice');
    Route::post('/verify-email', [Auth\VerifyEmailController::class, 'verify'])->middleware('throttle:6,1')->name('verification.verify');
    Route::post('/verify-email/resend', [Auth\VerifyEmailController::class, 'resend'])->middleware('throttle:3,1')->name('verification.send');
});

// ordering needs a verified account
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/checkout', fn () => redirect()->to(route('home').'#/checkout'))->name('checkout');
    Route::post('/orders', [OrderController::class, 'store'])->middleware('throttle:10,1')->name('orders.store');

    Route::prefix('account')->name('account.')->middleware('customer')->group(function () {
        Route::get('/', fn () => redirect()->route('account.orders'));
        Route::get('/orders', [Account\OrderController::class, 'index'])->name('orders');
        Route::get('/orders/{order}', [Account\OrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/reorder', [Account\OrderController::class, 'reorder'])->name('orders.reorder');

        Route::get('/profile', [Account\ProfileController::class, 'edit'])->name('profile');
        Route::put('/profile', [Account\ProfileController::class, 'update'])->name('profile.update');
        Route::put('/password', [Account\ProfileController::class, 'password'])->name('password');

        Route::get('/addresses', [Account\AddressController::class, 'index'])->name('addresses');
        Route::post('/addresses', [Account\AddressController::class, 'store'])->name('addresses.store');
        Route::put('/addresses/{address}', [Account\AddressController::class, 'update'])->name('addresses.update');
        Route::delete('/addresses/{address}', [Account\AddressController::class, 'destroy'])->name('addresses.destroy');
    });
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', fn () => redirect(auth()->user()->adminHome()))->name('home');

    Route::middleware("can:manage,'reports'")->group(function () {
        Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');
        Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports');
        Route::get('/reports/export/{type}', [Admin\ReportController::class, 'export'])->name('reports.export');
    });

    Route::middleware("can:manage,'orders'")->group(function () {
        Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');
        Route::post('/orders/{order}/hold', [Admin\OrderController::class, 'hold'])->name('orders.hold');
        Route::get('/orders/{order}/print', [Admin\OrderController::class, 'print'])->name('orders.print');
        Route::get('/orders/{order}/receipt', [Admin\OrderController::class, 'receipt'])->name('orders.receipt');
    });

    Route::get('/customers', [Admin\CustomerController::class, 'index'])->middleware("can:manage,'customers'")->name('customers.index');

    Route::middleware("can:manage,'menu'")->group(function () {
        Route::resource('products', Admin\ProductController::class)->except('show');
        Route::post('/extras', [Admin\ExtraController::class, 'store'])->name('extras.store');
        Route::put('/extras/{extra}', [Admin\ExtraController::class, 'update'])->name('extras.update');
        Route::delete('/extras/{extra}', [Admin\ExtraController::class, 'destroy'])->name('extras.destroy');
    });

    Route::middleware("can:manage,'sponsorships'")->group(function () {
        Route::get('/sponsorships', [Admin\SponsorshipController::class, 'index'])->name('sponsorships.index');
        Route::patch('/sponsorships/{sponsorship}', [Admin\SponsorshipController::class, 'update'])->name('sponsorships.update');
        Route::resource('packages', Admin\PackageController::class)->except('show');
        Route::get('/terms', [Admin\TermController::class, 'index'])->name('terms.index');
        Route::post('/terms', [Admin\TermController::class, 'store'])->name('terms.store');
        Route::put('/terms/{term}', [Admin\TermController::class, 'update'])->name('terms.update');
        Route::delete('/terms/{term}', [Admin\TermController::class, 'destroy'])->name('terms.destroy');
        Route::post('/terms/{term}/{direction}', [Admin\TermController::class, 'move'])->whereIn('direction', ['up', 'down'])->name('terms.move');
    });

    Route::middleware("can:manage,'content'")->group(function () {
        Route::resource('events', Admin\EventController::class)->except('show');
        Route::resource('reviews', Admin\ReviewController::class)->except('show');
        Route::get('/pages', [Admin\PageController::class, 'index'])->name('pages.index');
        Route::get('/pages/{page}/edit', [Admin\PageController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [Admin\PageController::class, 'update'])->name('pages.update');
    });

    Route::middleware("can:manage,'settings'")->group(function () {
        Route::get('/settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    });

    Route::middleware("can:manage,'team'")->group(function () {
        Route::get('/team', [Admin\TeamController::class, 'index'])->name('team.index');
        Route::post('/team', [Admin\TeamController::class, 'store'])->name('team.store');
        Route::put('/team/{member}', [Admin\TeamController::class, 'update'])->name('team.update');
        Route::delete('/team/{member}', [Admin\TeamController::class, 'destroy'])->name('team.destroy');
    });
});
