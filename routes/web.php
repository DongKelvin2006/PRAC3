<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;


use App\Http\Controllers\PlayerController;
use App\Http\Controllers\TeamController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('mainpage');
});

Route::middleware(['auth', 'admin'])->group(function () {


Route::get('/admin', [LoginController::class, 'index'])
    ->middleware(['auth', 'admin']);

    Route::get('/admin', [LoginController::class, 'index'])
        ->name('admin');

    Route::get('/admin/editusers', [AdminController::class, 'editusers'])
        ->name('admin.editusers');


    Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])
        ->name('admin.users.update');

});

Route::get('/teams', [TeamController::class, 'index'])
    ->name('teams.index');

Route::get('/teams/create', [TeamController::class, 'create'])
    ->middleware('auth')
    ->name('teams.create');

Route::post('/teams', [TeamController::class, 'store'])
    ->middleware('auth')
    ->name('teams.store');

Route::post('/teams/{team}/players', [PlayerController::class, 'store'])
    ->middleware('auth')
    ->name('teams.players.store');
Route::get('/topscores', [PlayerController::class, 'index'])
    ->name('topscores.index');
