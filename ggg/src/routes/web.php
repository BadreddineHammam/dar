<?php

use App\Http\Controllers\HelloWorldController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HelloWorldController::class, 'index'])->name('home');
Route::get('/hello', [HelloWorldController::class, 'index'])->name('hello');