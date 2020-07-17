<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

//-> ADMIN ROUTES
Route::resource('/admin', 'AdminController', [
    'except' => ['show','destroy'], //we won't have destroy and show methods on admin panel
]);
Auth::routes();

//-> SITE ROUTES
Route::get('/','HomeController@index');
Route::get('/home', 'HomeController@index')->name('site.index');
Route::get('/search', 'HomeController@search')->name('site.search');
Route::get('/{title?}', 'HomeController@detail')->name('site.detail');
