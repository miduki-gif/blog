<?php

use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome');

// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

// Route::view('profile', 'profile')
//     ->middleware(['auth'])
//     ->name('profile');
Route::view('/','Home');
Route::view('/create','Create');
Route::view('/create','EditArticle');
Route::view('/Article','Article');
require __DIR__.'/auth.php';
