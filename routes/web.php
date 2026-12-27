<?php

use App\Http\Controllers\ArtisanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\FirebaseController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\OtpRegistrationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Route;

// ---- Public ----
Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/explorer', [CatalogController::class, 'index'])->name('explorer');
Route::get('/produit/{id}', [ProductController::class, 'show'])->whereNumber('id')->name('product.show');
Route::get('/artisan/{id}', [ArtisanController::class, 'show'])->whereNumber('id')->name('artisan.show');

// ---- Localisation ----
Route::get('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['fr', 'ar'], true)) {
        session(['locale' => $locale]);
        app()->setLocale($locale);
    }

    return redirect()->back();
})->name('locale.switch');

// ---- API (JSON) ----
Route::get('/api/live-search', [CatalogController::class, 'liveSearch'])->name('api.live-search');
Route::get('/api/filter-products', [CatalogController::class, 'filter'])->name('api.filter');
Route::post('/api/auth/firebase', [FirebaseController::class, 'verify'])->name('api.auth.firebase');

// ---- Auth ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [OtpRegistrationController::class, 'sendOtp']);
    Route::get('/verify-otp', [OtpRegistrationController::class, 'showVerify'])->name('otp.verify.form');
    Route::post('/verify-otp', [OtpRegistrationController::class, 'verifyOtp'])->name('otp.verify');
    Route::post('/resend-otp', [OtpRegistrationController::class, 'resendOtp'])->name('otp.resend');
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetOtp'])->name('password.email');
    Route::get('/verify-reset-otp', [ForgotPasswordController::class, 'showVerify'])->name('password.verify.form');
    Route::post('/verify-reset-otp', [ForgotPasswordController::class, 'verifyResetOtp'])->name('password.verify');
    Route::get('/reset-password', [ForgotPasswordController::class, 'showReset'])->name('password.reset.form');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.reset');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---- Espace client ----
Route::middleware('auth')->group(function () {
    Route::get('/mon-compte', [ClientController::class, 'index'])->name('client.account');
    Route::put('/mon-compte', [ClientController::class, 'update'])->name('client.update');
});

// ---- Espace vendeur ----
Route::prefix('vendeur')->name('seller.')->middleware(['auth', 'vendeur'])->group(function () {
    Route::get('/', [SellerController::class, 'dashboard'])->name('dashboard');
    Route::get('/produits', [SellerController::class, 'products'])->name('products');
    Route::get('/produits/ajouter', [SellerController::class, 'create'])->name('create');
    Route::post('/produits', [SellerController::class, 'store'])->name('store');
    Route::get('/produits/{id}/modifier', [SellerController::class, 'edit'])->whereNumber('id')->name('edit');
    Route::put('/produits/{id}', [SellerController::class, 'update'])->whereNumber('id')->name('update');
    Route::delete('/produits/{id}', [SellerController::class, 'destroy'])->whereNumber('id')->name('destroy');
    Route::get('/profil', [SellerController::class, 'profile'])->name('profile');
    Route::put('/profil', [SellerController::class, 'updateProfile'])->name('profile.update');
    Route::get('/assistance', [SellerController::class, 'help'])->name('help');
});