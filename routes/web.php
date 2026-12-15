<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('mainpage');
});

Route::get('/admin', [LoginController::class, 'index'])
    ->middleware(['auth', 'admin']);

Route::view('/teams', 'teams');

Route::view('/teams/create', 'create');
