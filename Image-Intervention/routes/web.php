<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageGalleryController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/images',ImageGalleryController::class);
