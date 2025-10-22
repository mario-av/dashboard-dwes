<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController; 


Route::get('/', [DashboardController::class, 'index'])->name('main.index');
Route::get('/dashboard', function () {return view('dashboard.index'); });