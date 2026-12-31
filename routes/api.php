<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

/*Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});*/

Route::get('/register/mobile/{number}','App\Http\Controllers\site\mainController@register');
Route::post('/register/mobile','App\Http\Controllers\site\mainController@register');
Route::get('/code/mobile/{number}/{code}','App\Http\Controllers\site\mainController@checkcode');