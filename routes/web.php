<?php

use App\Routes\Route;
use App\Controllers\HomeController;
use App\Controllers\UserController;

Route::get('/', 'HomeController@index');
Route::get('/home', 'HomeController@index');

// Anciennes routes clients désactivées
//Route::get('/clients', 'ClientController@index');
//Route::get('/client/show', 'ClientController@show');
//Route::get('/client/create', 'ClientController@create');
//Route::post('/client/create', 'ClientController@store');
//Route::get('/client/edit', 'ClientController@edit');
//Route::post('/client/edit', 'ClientController@update');
//Route::post('/client/delete', 'ClientController@delete');

// Inscription
Route::get('/user/create', 'UserController@create');
Route::post('/user/create', 'UserController@store');
Route::get('/register', 'UserController@create');

// Gestion du profil client
Route::get('/user', 'UserController@show');
Route::get('/user/edit', 'UserController@edit');
Route::post('/user/edit', 'UserController@update');

// Gestion des commandes
Route::get('/orders', 'OrderController@index');
Route::get('/orders/{id}', 'OrderController@show');

Route::get('/shops/{id}/order', 'OrderController@create');
Route::post('/shops/{id}/order', 'OrderController@store');

Route::post('/orders/{id}/cancel', 'OrderController@cancel');
Route::post('/orders/{id}/delete', 'OrderController@delete');

// Authentification
Route::get('/login', 'AuthController@create');
Route::post('/login', 'AuthController@store');
Route::post('/logout', 'AuthController@delete');

// API
Route::get('/api/stores', 'ApiController@stores');
Route::post('/api/cities', 'ApiController@cities');
Route::post('/api/account/password/validate', 'ApiController@validatePassword');

// Gestion des crèmeries
Route::get('/shops/owned', 'ShopController@owned');

Route::get('/shops/create', 'ShopController@create');
Route::post('/shops/create', 'ShopController@store');

Route::get('/shops/edit/{id}', 'ShopController@edit');
Route::post('/shops/edit/{id}', 'ShopController@update');

Route::post('/shops/delete/{id}', 'ShopController@delete');

// Gestion des favoris
Route::get('/shops/favorites', 'FavoriteController@index');

Route::post('/shops/{id}/favorites', 'FavoriteController@store');

Route::post('/shops/{id}/favorites/delete', 'FavoriteController@delete');

// Consultation publique
Route::get('/shops/{id}', 'ShopController@show');

Route::dispatch();
