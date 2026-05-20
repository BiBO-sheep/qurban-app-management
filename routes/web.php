<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Livewire\Dashboard;
use App\Livewire\Panitia;
use App\Livewire\Hewan;
use App\Livewire\Mudhohi;
use App\Livewire\Mustahiq;
use App\Livewire\Rab;
use App\Livewire\Settings;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Kumpulan route utama yang DILINDUNGI sistem Login Breeze
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/panitia', Panitia::class)->name('panitia');
    Route::get('/hewan', Hewan::class)->name('hewan');
    Route::get('/mudhohi', Mudhohi::class)->name('mudhohi');
    Route::get('/mustahiq', Mustahiq::class)->name('mustahiq');
    Route::get('/rab', Rab::class)->name('rab');
    Route::get('/settings', Settings::class)->name('settings');
});

// Rute Logout Manual untuk Livewire/Breeze
Route::post('/logout', function (Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// Halaman Profile Bawaan Breeze
Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Memuat semua rute Autentikasi bawaan Breeze
require __DIR__ . '/auth.php';
