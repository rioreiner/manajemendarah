<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BloodController;

Route::get('/', [BloodController::class, 'dashboard'])->name('dashboard');
Route::resource('blood', BloodController::class);