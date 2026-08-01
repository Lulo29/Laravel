<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('crud/{modelName}')->group(function () {
    Route::get('/', [DynamicCrudController::class, 'index'])->name('dynamic.index');
    Route::get('/create', [DynamicCrudController::class, 'create'])->name('dynamic.create');
    Route::post('/', [DynamicCrudController::class, 'store'])->name('dynamic.store');
});