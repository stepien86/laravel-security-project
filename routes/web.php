<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SecureController;
use App\Http\Controllers\VulnerableController;
use Illuminate\Support\Facades\Route;

// ─── Strona główna ────────────────────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ─── Auth routes (Breeze) — login, register, logout, password reset ──────────
// TA LINIA MUSI BYĆ ODKOMENTOWANA — Breeze rejestruje trasę 'login' właśnie tutaj
require __DIR__ . '/auth.php';

// ─── Chronione trasy (wymagają zalogowania) ───────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profil użytkownika (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── STRONA PODATNA ──────────────────────────────────────────────────────
    Route::get('/vulnerable', [VulnerableController::class, 'index'])
        ->name('vulnerable.index');

    // ── STRONA BEZPIECZNA ───────────────────────────────────────────────────
    Route::get('/secure', [SecureController::class, 'index'])
        ->name('secure.index');

    Route::post('/secure/calculate', [SecureController::class, 'calculate'])
        ->name('secure.calculate');
});
