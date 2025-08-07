<?php

use Illuminate\Http\Request;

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

Route::group(['middleware' => ['auth:api', 'cors']], function() {
    
    Route::apiResource('plans', 'PlanController');
    Route::post('/verify-user', 'UserController@verify');
    Route::get('/logout-api','UserController@logoutApi');

});

Route::get('plans', 'PlanController@index');
