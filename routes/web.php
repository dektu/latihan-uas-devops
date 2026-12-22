<?php

use App\Http\Controllers\SquareRootController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::post('/square-root', [SquareRootController::class, 'calculate'])->name('square-root');