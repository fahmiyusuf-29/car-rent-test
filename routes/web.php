<?php

namespace App\Livewire;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HomePelangganController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Livewire\FormPesanMobil;
use App\Services\CarApiService;

Route::get('sewamobil/{mobilId}', FormPesanMobil::class)->name('sewamobil')->middleware('auth');

// Test CarAPI integration
Route::get('/test-carapi', function (CarApiService $carApi) {
    return [
        'status' => '✅ CarAPI Working!',
        'sample_years' => array_slice($carApi->getYears(), 0, 10),
        'sample_makes_2024' => array_slice($carApi->getMakes(2024), 0, 10),
        'toyota_models_2024' => array_slice($carApi->getModels('Toyota', 2024), 0, 5),
    ];
});

Route::get('/', [HomeController::class, 'index'])->name('home')->middleware('auth');

Route::get('register', [RegisterController::class, 'index'])->name('register');
Route::post('register', [RegisterController::class, 'store'])->name('register.store');
Route::get('login', [LoginController::class, 'index'])->name('login');
Route::post('login', [LoginController::class, 'proses'])->name('login.proses');
Route::get('login/keluar', [LoginController::class, 'keluar'])->name('login.keluar');

Route::get('forgot-password', function () {
    return view('forgot-password.index');
})->name('forgot-password');

Route::get('users', function () {
    return view('users.index');
})->name('users')->middleware('auth');

Route::get('mobil', function () {
    return view('mobil.index');
})->name('mobil')->middleware('auth');

Route::get('transaksi', function () {
    return view('transaksi.index');
})->name('transaksi')->middleware('auth');

Route::get('laporan', function () {
    return view('laporan.index');
})->name('laporan')->middleware('auth');



#PELANGGAN
Route::get('home-pelanggan', function () {
    return view('pelanggan.mobil.index');
})->name('home-pelanggan')->middleware('auth');

Route::get('pesan-mobil/{id}', function ($id) {
    return view('pelanggan.mobil.sewamobil', ['id' => $id]);
})->name('sewamobil')->middleware('auth');

Route::get('list-mobil', function () {
    return view('livewire.mobil-component-pelanggan');
})->name('list-mobil')->middleware('auth');

Route::get('transaksi-saya', function () {
    return view('pelanggan.transaksi.index');
})->name('transaksi-saya')->middleware('auth');

Route::get('profile', function () {
    return view('profile.index');
})->name('profile')->middleware('auth');

Route::get('settings', function () {
    return view('settings.index');
})->name('settings')->middleware('auth');
