<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [
    App\Http\Controllers\StartFlowController::class, 'index'
    ]);
Route::post('/', [
    App\Http\Controllers\StartFlowController::class, 'save'
    ]);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
