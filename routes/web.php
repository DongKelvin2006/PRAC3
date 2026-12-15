<?php
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\TeamController;


use App\Http\Controllers\LoginController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\TeamController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('mainpage');
});



Route::get('/admin', [LoginController::class, 'index'])
    ->middleware(['auth', 'admin']);

Route::view('/teams', 'teams');

Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
Route::get('/teams/create', [TeamController::class, 'create'])
    ->middleware('auth')
    ->name('teams.create');
Route::post('/teams', [TeamController::class, 'store'])
    ->middleware('auth')
    ->name('teams.store');

Route::post('/teams/{team}/players', [PlayerController::class, 'store'])
    ->middleware('auth');
