<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\TagController as AdminTagController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contacts/confirm', [ContactController::class, 'confirm'])->name('contact.confirm');
Route::post('/contacts/back', [ContactController::class, 'back'])->name('contact.back');
Route::post('/contacts', [ContactController::class, 'store'])->name('contact.store');
Route::get('/thanks', [ContactController::class, 'thanks'])->name('contact.thanks');
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminContactController::class, 'index'])->name('contact.index');
    Route::get('/contacts/{contact}', [AdminContactController::class, 'show'])->name('contact.show');
    Route::delete('/contacts/{contact}', [AdminContactController::class, 'destroy'])->name('contact.destroy');
    Route::get('/tags/{id}/edit', [AdminTagController::class, 'edit'])->name('tag.edit');
    Route::post('/tags', [AdminTagController::class, 'store'])->name('tag.store');
    Route::put('/tags/{id}', [AdminTagController::class, 'update'])->name('tag.update');
    Route::delete('/tags/{id}', [AdminTagController::class, 'destroy'])->name('tag.destroy');
});