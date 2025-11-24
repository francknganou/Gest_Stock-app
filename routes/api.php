<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MouvementController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/mouvements', [MouvementController::class, 'store']);
    Route::get('/dashboard', [DashboardController::class, 'index']);
});

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::middleware(['auth:sanctum', 'admin'])->get('/dashboard', [DashboardController::class, 'index']);

Route::middleware(['auth:sanctum'])->post('/mouvements', [MouvementController::class, 'store']);