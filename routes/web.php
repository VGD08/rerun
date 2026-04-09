<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/about-me', function () {
    return view('about-me');
});

Route::get('/users', function () {
    $username = "VGD";
    return view('users', compact(var_name: "username"));
});

route ::resource("games", App\Http\Controllers\GameController:: class);