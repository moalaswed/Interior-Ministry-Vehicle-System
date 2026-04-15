<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

// Custom Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout.post')->middleware('auth');

Route::get('/dashboard', function () {
    if (!auth()->check()) {
        return redirect('/login');
    }

    return redirect(auth()->user()->defaultPanelPath());
})->name('dashboard.redirect');
