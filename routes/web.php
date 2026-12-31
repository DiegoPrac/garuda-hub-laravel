<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
})->name('home');

if (config('portfolio.enabled')) {
    require __DIR__.'/demo.php';
} else {
Route::middleware('guest')->group(function () {

    // Registrasi
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');
});

}

// Logout untuk pengguna yang sudah login
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware(config('portfolio.enabled') ? ['auth','throttle:30,1'] : ['auth'])
    ->name('logout');

// CRUD proyek GarudaHub
Route::resource('projects', ProjectController::class)
    ->middleware(config('portfolio.enabled') ? ['auth','throttle:60,1'] : ['auth']);

// Developer mengirim penawaran
Route::post('/projects/{project}/bids', [BidController::class, 'store'])
    ->middleware(config('portfolio.enabled') ? ['auth','throttle:30,1'] : ['auth'])
    ->name('bids.store');

// Klien memilih pemenang lelang
Route::post('/projects/{project}/bids/{bid}/winner', [BidController::class, 'selectWinner'])
    ->middleware(config('portfolio.enabled') ? ['auth','throttle:30,1'] : ['auth'])
    ->name('bids.winner');

// Klien memberikan rating kepada developer pemenang
Route::post('/projects/{project}/rating', [RatingController::class, 'store'])
    ->middleware(config('portfolio.enabled') ? ['auth','throttle:30,1'] : ['auth'])
    ->name('ratings.store');
