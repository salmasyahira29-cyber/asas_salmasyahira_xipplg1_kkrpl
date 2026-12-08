<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/data-guru', function () {
    return view('data-guru');
})->name('data-guru');

Route::get('/about', function () {
    return view('about');
})->name('about');