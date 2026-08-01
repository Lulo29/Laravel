<?php

use App\Models\Picture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PictureController as Pictur ;
use App\Http\Controllers\AuthentificationController as Auth;
use App\Http\Controllers\parcController as Parc;
use App\Http\Controllers\MessageApiController;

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

Route::post('/pictures', [Pictur::class, 'search'])->withoutMiddleware(['throttle:api']);
Route::get('/pictures/{id}', [Pictur::class, 'show'])->withoutMiddleware(['throttle:api'])->middleware('App\Http\Middleware\React');
Route::get('/parcs', [Parc::class, 'index'])->withoutMiddleware(['throttle:api']); 
Route::delete('/pictures/{id}', [Pictur::class, 'delete'])->withoutMiddleware(['throttle:api'])->middleware('App\Http\Middleware\React');
Route::post('/pictures/store', [Pictur::class, 'store'])->withoutMiddleware(['throttle:api'])->middleware('App\Http\Middleware\React');
Route::post('/parcs/stock', [Parc::class, 'stock'])->withoutMiddleware(['throttle:api'])->middleware('App\Http\Middleware\React');

Route::get('/pictures/{id}/checkLike', [Pictur::class, 'checkLike'])->withoutMiddleware(['throttle:api'])->middleware('App\Http\Middleware\React');
Route::get('/pictures/{id}/handleLike', [Pictur::class, 'handleLike'])->withoutMiddleware(['throttle:api'])->middleware('App\Http\Middleware\React');
Route::get('/pictures/{id}/getLikeCount', [Pictur::class, 'getLikeCount'])->withoutMiddleware(['throttle:api'])->middleware('App\Http\Middleware\React');
Route::post('/register', [Auth::class, 'register'])->withoutMiddleware(['throttle:api']);
Route::get('/getUsers', [Auth::class, 'getUsers'])->withoutMiddleware(['throttle:api']);
Route::get('/getUsers/{id}', [Auth::class, 'getUsers'])->withoutMiddleware(['throttle:api']);
Route::post('/login', [Auth::class, 'login'])->withoutMiddleware(['throttle:api']);

// Routes pour l'espace de discussion de la plateforme d'entraide
Route::get('exchanges/{exchangeId}/messages', [MessageApiController::class, 'getChatRoom']);
Route::post('messages', [MessageApiController::class, 'sendMessage']);


