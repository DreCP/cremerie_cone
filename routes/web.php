<?php

use App\Routes\Route;

Route::get('/', 'HomeController@index');

Route::get('/register', 'UserController@create');
Route::post('/register', 'UserController@store');

Route::get('/login', 'AuthController@create');
Route::post('/login', 'AuthController@store');
Route::post('/logout', 'AuthController@delete');

Route::get('/account', 'UserController@show');

Route::dispatch();