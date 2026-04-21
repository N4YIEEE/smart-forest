<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register-user', function () {
    return view('register-user');
});

Route::get('/login-user', function () {
    return view('login-user');
});

Route::get('/dashboard-user', function () {
    return view('dashboard-user');
});

Route::get('/login-petugas', function () {
    return view('login-petugas');
});

Route::get('/dashboard-petugas', function () {
    return view('dashboard-petugas');
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/log-activity', function () {
    return view('log-activity');
});

Route::get('/map', function () {
    return view('map'); 
})->name('map');