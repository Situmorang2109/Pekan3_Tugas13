<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman Home
Route::get('/', function () {
    return view('home');
})->name('home');

// Halaman Register
Route::get('/register', function () {
    return view('register');
})->name('register');

// Halaman Welcome (setelah submit form)
Route::post('/welcome', function (Request $request) {
    $fname = $request->input('fname');
    $lname = $request->input('lname');
    return view('welcome', compact('fname', 'lname'));
})->name('welcome');
