<?php

use App\Http\Controllers\ShopController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\PersonController;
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

Route::get('shop', [ShopController::class, 'apiIndex']);
Route::post('shop', [ShopController::class, 'apiStore']);
Route::get('shop/{id}', [ShopController::class, 'apiShow'])->name('shop.show');
Route::put('shop/{id}', [ShopController::class, 'apiUpdate'])->name('shop.update');
Route::delete('shop/{id}', [ShopController::class, 'apiDestroy'])->name('shop.destroy');

Route::get('pet', [PetController::class, 'apiIndex']);
Route::post('pet', [PetController::class, 'apiStore']);
Route::get('pet/{id}', [PetController::class, 'apiShow'])->name('pet.show');
Route::put('pet/{id}', [PetController::class, 'apiUpdate'])->name('pet.update');
Route::delete('pet/{id}', [PetController::class, 'apiDestroy'])->name('pet.destroy');

Route::get('person', [PersonController::class, 'apiIndex']);
Route::post('person', [PersonController::class, 'apiStore']);
Route::get('person/{id}', [PersonController::class, 'apiShow'])->name('person.show');
Route::put('person/{id}', [PersonController::class, 'apiUpdate'])->name('person.update');
Route::delete('person/{id}', [PersonController::class, 'apiDestroy'])->name('person.destroy');