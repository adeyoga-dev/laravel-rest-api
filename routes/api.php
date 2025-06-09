<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\QuoteController;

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

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('quote', QuoteController::class);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/file-upload', [AuthController::class, 'file']);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Route::get('/quote/{id}', function ($id) {
//     $data = Quote::find($id);
//     return response()->json($data);
// });

// Route::get('/quote/{id}', [QuoteController::class, 'show'])->name('quote.show');

// Route::delete('/quote/{quote}', [QuoteController::class, 'destroy']);
