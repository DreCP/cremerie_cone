<?php

use App\Routes\Route;

Route::get('/', 'HomeController@index');

Route::get('/register', 'UserController@create');
Route::post('/register', 'UserController@store');

Route::dispatch();