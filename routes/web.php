<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\ScanController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('users', UserController::class);


Route::get('/homepage', [HomepageController::class, 'index'])->name('homepage');
Route::post('/homepage/scans', [HomepageController::class, 'storeScans'])->name('homepage.storeScans');
Route::get('/scan', [ScanController::class, 'index'])->name('scan');
Route::post('/summary', [ScanController::class, 'store'])->name('summary');
Route::get('/summary/{scan}/pdf', [ScanController::class, 'pdf'])->name('summary.pdf');

Route::get('/summary/{scan}/print', [ScanController::class, 'print'])->name('summary.print');

// Route::put('/scans/{scan}', [ScanController::class, 'update'])->name('scans.update');



