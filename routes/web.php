<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;




Route::get('/', function () {
    return view('home');
});

Route::get('/admin', [AdminController::class, 'index'])->middleware(['auth', 'admin']);
