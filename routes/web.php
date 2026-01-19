<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', [AuthController::class, 'showHome'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Simple dashboards
Route::middleware(['auth'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('dashboards.admin'); // simple admin dashboard
    })->name('admin.dashboard');

    Route::get('/staff/dashboard', function () {
        return view('dashboards.staff'); // simple staff dashboard
    })->name('staff.dashboard');

});
