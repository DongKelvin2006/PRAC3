<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayerController;

Route::get('/', function () {
    return view('mainpage');
});
Route::get('/admin', [LoginController::class, 'index'])
    ->middleware(['auth', 'login']);

Route::view('/', 'mainpage');
Route::get('/teams', [TeamController::class, 'index']);

Route::view('/teams/create', 'create');

Route::post('/teams/{team}/players', [PlayerController::class, 'store'])
    ->middleware('auth');
