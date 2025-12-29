<?php

use App\Enum\RoleEnum;
use App\Http\Controllers\Dashboard\AnggotaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/about', function () {
    return view('pages.about');
});

Route::get('/roster', function () {
    return view('pages.roster');
});

Route::get('/events', function () {
    return view('pages.event');
});

Route::get('/achievements', function () {
    return view('pages.achievement');
});

Route::get('/contact', function () {
    return view('pages.contact');
});

Route::get('/gallery', function () {
    return view('pages.gallery');
});

Route::middleware('auth ')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Role Anggota Routes
Route::middleware(['auth', 'role:' . RoleEnum::ANGGOTA->value])->prefix('anggota')->name('dashboard.')->group(function () {
    Route::get('/dashboard', [AnggotaController::class, 'dashboard'])->name('anggota');
    Route::get('/profile', [AnggotaController::class, 'profile'])->name('profile');
    Route::get('/roster', [AnggotaController::class, 'roster'])->name('roster');
    Route::get('/events', [AnggotaController::class, 'events'])->name('events');
    Route::get('/announcements', [AnggotaController::class, 'announcements'])->name('announcements');
    Route::get('/achievements', [AnggotaController::class, 'achievements'])->name('achievements');
});

// Role Pengurus
Route::middleware(['role:'.RoleEnum::PENGURUS->value])->group(function () {
    // Endpoint role pengurus taruh sini
});

// Role Pembina
Route::middleware(['role:'.RoleEnum::PEMBINA->value])->group(function () {
    // Endpoint role pembina taruh sini
});

// Auth routes
require __DIR__ . '/auth.php';
