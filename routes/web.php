<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LansiaController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index']);

/*
|--------------------------------------------------------------------------
| LANSIA
|--------------------------------------------------------------------------
*/

Route::get('/lansia', [LansiaController::class, 'index']);
Route::get('/lansia/create', [LansiaController::class, 'create']);
Route::post('/lansia', [LansiaController::class, 'store']);
Route::get('/lansia/{id}/edit', [LansiaController::class, 'edit']);
Route::put('/lansia/{id}', [LansiaController::class, 'update']);
Route::delete('/lansia/{id}', [LansiaController::class, 'destroy']);