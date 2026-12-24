<?php

use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\SyncController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/books/sync', [SyncController::class, 'sync']);
Route::get('/sync-logs', [SyncController::class, 'logs']);
Route::apiResource('books', BookController::class);
