<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('mainpage');
});
Route::get('/admin', [LoginController::class, 'index'])
    ->middleware(['auth', 'login']);

    Route::view('/', 'mainpage');
Route::view('/teams', 'teams');

Route::view('/teams/create', 'create');
