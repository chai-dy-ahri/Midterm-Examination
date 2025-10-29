<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/About', function () {
    return view('aboutme.aboutme');
});

Route::get('/Gallery', function () {
    return view('gallery.gallery');
});