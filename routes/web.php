<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [
    App\Http\Controllers\StartFlowController::class, 'index'
    ]);
Route::post('/', [
    App\Http\Controllers\StartFlowController::class, 'save'
    ]);
Route::get('/listar', [
    App\Http\Controllers\StartFlowController::class, 'listar'
    ]);
Route::get('/edit/{id}', [
    App\Http\Controllers\StartFlowController::class, 'edit'
    ]);


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
