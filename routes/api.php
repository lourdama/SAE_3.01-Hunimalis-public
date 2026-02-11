<?php

use App\Http\Controllers\ChatbotController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['throttle:60,1'])->group(function () {
    
    Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])
        ->name('api.chatbot.ask');

});

Route::middleware(['chatbot.token', 'throttle:60,1'])->prefix('chatbot')->group(function () {
    Route::get('/features', [ChatbotController::class, 'features'])->name('api.chatbot.features');
    Route::get('/pages', [ChatbotController::class, 'pages'])->name('api.chatbot.pages');
    Route::get('/stats', [ChatbotController::class, 'stats'])->name('api.chatbot.stats');
});
