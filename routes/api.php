<?php

use App\Http\Controllers\AIController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\TextController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/analyze', [AIController::class, 'analyze']);
Route::post('/chat', [ChatbotController::class, 'chat']);

Route::post('/text/resum',  [TextController::class, 'analize']);
Route::post('/text/correct', [TextController::class, 'analize']);
Route::post('/text/traduction', [TextController::class, 'analize']);