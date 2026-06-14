<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use App\Http\Controllers\Member\ProfileController as MemberProfileController;
use App\Http\Controllers\Member\SubscriptionController as MemberSubscriptionController;
use App\Http\Controllers\Member\CmiController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/payment/cmi/callback', [CmiController::class, 'callback'])->name('payment.cmi.callback')->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Member routes
Route::prefix('member')->name('member.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile/edit', [MemberProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [MemberProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [MemberProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/subscription/renew', [MemberSubscriptionController::class, 'showRenew'])->name('subscription.renew');
    Route::post('/subscription/renew', [MemberSubscriptionController::class, 'renew'])->name('subscription.renew');
    Route::post('/payment/card', [MemberSubscriptionController::class, 'showCard'])->name('payment.card.show');
    Route::post('/payment/card/process', [MemberSubscriptionController::class, 'processCard'])->name('payment.virtual.process');
    Route::post('/payment/cmi/pay', [CmiController::class, 'pay'])->name('payment.cmi.pay');
    Route::match(['get','post'], '/payment/cmi/success', [CmiController::class, 'success'])->name('payment.cmi.success');
    Route::match(['get','post'], '/payment/cmi/fail', [CmiController::class, 'fail'])->name('payment.cmi.fail');
});

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Members
    Route::resource('members', MemberController::class);

    // Plans
    Route::resource('plans', PlanController::class)->except(['show']);

    // Payments
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::patch('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

    // Contact messages
    Route::get('/contact', [ContactMessageController::class, 'index'])->name('contact.index');
    Route::patch('/contact/{message}/read', [ContactMessageController::class, 'markRead'])->name('contact.read');
    Route::delete('/contact/{message}', [ContactMessageController::class, 'destroy'])->name('contact.destroy');
});
