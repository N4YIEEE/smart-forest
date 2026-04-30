<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

Route::get('/log-activity', function () {
    return view('log-activity');
});

Route::get('/map', function () {
    return view('map'); 
})->name('map');

Route::post('/login-petugas', function (Request $request) {

    $user = DB::table('petugas')
        ->where('email', $request->email)
        ->where('password', $request->password)
        ->first();

    if ($user) {
        session([
            'login' => true,
            'nama' => $user->nama,
            'email' => $user->email
        ]);

        return redirect('/dashboard-petugas');
    } else {
        return back()->with('error', 'Akun mu tidak terdaftar');
    }
});

