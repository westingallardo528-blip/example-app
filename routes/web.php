<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomepageController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('users', UserController::class);


Route::get('/homepage', [HomepageController::class, 'index'])->name('homepage');
Route::post('/homepage/scans', [HomepageController::class, 'storeScans'])->name('homepage.storeScans');



