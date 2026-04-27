<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class,'home']);
Route::get('/restourant', [App\Http\Controllers\HomeController::class,'restourantIndex']);
Route::get('/food', [App\Http\Controllers\HomeController::class,'foodIndex']);
Route::get('/food/show/{id}', [App\Http\Controllers\HomeController::class,'foodShow']);
Route::get('/category', [App\Http\Controllers\HomeController::class,'categoryIndex']);
