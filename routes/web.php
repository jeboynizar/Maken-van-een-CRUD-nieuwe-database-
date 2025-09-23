<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Resource routes
Route::resource('projects', ProjectController::class);
Route::resource('sites', SiteController::class);

// Home route


