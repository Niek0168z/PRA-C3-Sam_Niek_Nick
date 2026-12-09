<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\TeamController;

Route::get('/', function () {
    return view('home');
});

Route::get('/admin', [AdminController::class, 'index'])->middleware(['auth', 'admin']);

Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
Route::get('/teams/create', [TeamController::class, 'create'])->middleware('auth')->name('teams.create');
Route::post('/teams', [TeamController::class, 'store'])->middleware('auth')->name('teams.store');
Route::get('/teams/goals', [TeamController::class, 'goals'])->name('teams.goals');


Route::get('/teams/{team}/players/create', [PlayerController::class, 'create'])
    ->middleware(['auth', 'can:addPlayer,team'])
    ->name('teams.players.create');
Route::post('/teams/{team}/players', [PlayerController::class, 'store'])
    ->middleware(['auth', 'can:addPlayer,team'])
    ->name('teams.players.store');

Route::get('/teams/{team}/players/create', [PlayerController::class, 'create'])->middleware(['auth', 'can:addPlayer,team'])->name('teams.players.create');
Route::post('/teams/{team}/players', [PlayerController::class, 'store'])->middleware(['auth', 'can:addPlayer,team'])->name('teams.players.store');
Route::get('/teams/{team}/players', [PlayerController::class, 'show'])->name('teams.players.show');

