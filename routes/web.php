<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RovController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/rov', [RovController::class, 'index'])->name('rov.index');
