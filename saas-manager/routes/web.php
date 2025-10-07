<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ProvisionStatusController;

Route::get('/', [LandingPageController::class, 'index'])->name('landing');
Route::get('/plans', [SubscriptionController::class, 'index'])->name('plans');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/status', [ProvisionStatusController::class, 'index'])->name('status')->middleware('auth');
