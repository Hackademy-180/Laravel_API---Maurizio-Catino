<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name("homepage");

Route::get('/about-us', [PublicController::class, 'about_us'])->name("about_us");
Route::get('about-us/detail/{id}', [PublicController::class, 'user_detail'])->name('user_detail');