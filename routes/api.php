<?php

use App\Http\Controllers\Api\ContactController;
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

Route::get('/hello', function () {
    return response()->json([
        'message' => 'Hello, World!',
    ]);
});

Route::get('/v1/contacts', [ContactController::class, 'index'])->name('index');
Route::get('/v1/contacts/{contact}', [ContactController::class, 'show'])->name('show');
Route::post('/v1/contacts', [ContactController::class, 'store'])->name('store');
Route::put('/v1/contacts/{contact}', [ContactController::class, 'update'])->name('update');
Route::delete('/v1/contacts/{contact}', [ContactController::class, 'destroy'])->name('destroy');
