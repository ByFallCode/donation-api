<?php


use App\Http\Controllers\DonnationController;
use App\Http\Controllers\ProjectController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('projects', [ProjectController::class, 'index']);
Route::get('projects/{id}', [ProjectController::class, 'show']);
Route::post('projects', [ProjectController::class,   'store']);
Route::put('projects/{id}', [ProjectController::class, 'update']);
Route::delete('projects/{id}', [ProjectController::class, 'destroy']);


Route::get('donations', [DonnationController::class, 'index']);
Route::get('donations/{id}', [DonnationController::class, 'show']);
Route::post('donations', [DonnationController::class, 'store']);
Route::put('donations/{id}', [DonnationController::class, 'update']);
Route::delete('donations/{id}', [DonnationController::class, 'destroy']);

