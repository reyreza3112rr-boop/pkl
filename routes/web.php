<?php

use Illuminate\Support\Facades\Route;

// redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// AUTH
Route::get('/login', 'AuthController@login')->name('login');
Route::post('/login', 'AuthController@loginPost')->name('login.post');

Route::get('/register', 'AuthController@register')->name('register');
Route::post('/register', 'AuthController@registerPost')->name('register.post');

Route::get('/logout', 'AuthController@logout')->name('logout');

// ADMIN DASHBOARD
Route::get('/admin/dashboard', function () {
    return view('dashboard.admin');
})->name('admin.dashboard')->middleware('auth');

// USER DASHBOARD
Route::get('/user/dashboard', function () {
    return view('dashboard.user');
})->name('user.dashboard')->middleware('auth');