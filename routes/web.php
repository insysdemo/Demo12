<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // return view('welcome');
    return view('admin.Auth.login');
});
Route::middleware('guest')->group(function () {

    Route::get('/', function () {
        return view('admin.auth.login');
    });

    Route::get('/login', [AuthController::class, 'loginForm'])->name('login.form');

    Route::get('admin/login', [AuthController::class, 'loginForm'])->name('admin.login.form');
    Route::post('admin/login', [AuthController::class, 'login'])->name('admin.login');
});
Route::middleware('auth')->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
});
