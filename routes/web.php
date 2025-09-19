<?php


use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SiteController;

Route::resource('projects', ProjectController::class);
Route::resource('sites', SiteController::class);
Route::get('/', function () {
    return view('welcome');
});