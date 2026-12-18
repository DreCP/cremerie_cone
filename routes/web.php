<?php

use App\Routes\Route;

Route::get('/', 'HomeController@index');

Route::get('/register', 'UserController@create');
Route::post('/register', 'UserController@store');

Route::get('/login', 'AuthController@create');
Route::post('/login', 'AuthController@store');
Route::post('/logout', 'AuthController@delete');

Route::post('/api/account/password/validate', 'UserController@validatePassword');

Route::get('/account', 'UserController@show');
Route::get('/account/orders', 'OrderController@index');
Route::get('/account/orders/show', 'OrderController@show');
Route::get('/account/edit', 'UserController@edit');
Route::post('/account/edit', 'UserController@update');

Route::get('/account/password', 'UserController@editPassword');
Route::post('/account/password', 'UserController@updatePassword');

Route::get('/account/delete', 'UserController@confirmDelete');
Route::post('/account/delete', 'UserController@delete');

Route::get('/shops/create', 'ShopController@create');
Route::post('/shops/create', 'ShopController@store');

Route::get('/shops/owned', 'ShopController@owned');
Route::get('/shops/show', 'ShopController@show');

Route::get('/shops/edit', 'ShopController@edit');
Route::post('/shops/edit', 'ShopController@update');

Route::get('/shops/delete', 'ShopController@confirmDelete');
Route::post('/shops/delete', 'ShopController@delete');

Route::get('/products/create', 'ProductController@create');
Route::post('/products/create', 'ProductController@store');
Route::post('/products/delete', 'ProductController@delete');

Route::post('/favorites', 'FavoriteController@store');
Route::post('/favorites/delete', 'FavoriteController@delete');
Route::get('/shops/favorites', 'FavoriteController@index');

Route::get('/reviews/create', 'ReviewController@create');
Route::post('/reviews', 'ReviewController@store');

Route::post('/api/cities', 'CityController@index');
Route::get('/api/shops', 'HomeController@search');

Route::get('/cart', 'CartController@index');
Route::post('/cart/add', 'CartController@add');
Route::post('/cart/update', 'CartController@update');
Route::post('/cart/delete', 'CartController@delete');
Route::post('/cart/confirm', 'CartController@confirm');

Route::post('/reviews', 'ReviewController@store');
Route::post('/reviews/delete', 'ReviewController@delete');

Route::dispatch();