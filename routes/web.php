<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\ScanController;

Route::get('/', [HomepageController::class, 'index'])->name('homepage');

Route::post('/homepage/login', [HomepageController::class, 'login'])->name('homepage.login');
Route::post('/logout', [HomepageController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::resource('users', UserController::class);
    Route::get('/scan', [ScanController::class, 'index'])->name('scan');
    Route::post('/summary', [ScanController::class, 'store'])->name('summary');
    Route::get('/summary/{scan}/pdf', [ScanController::class, 'pdf'])->name('summary.pdf');
    Route::get('/summary/{scan}/print', [ScanController::class, 'print'])->name('summary.print');
});



