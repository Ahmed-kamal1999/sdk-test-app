<?php

use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/login', function () {
    return view('pages.login');
})->name('login');

Route::get('/register', function () {
    return view('pages.register');
})->name('register');

// Protected pages (simulated - no real auth)
Route::get('/dashboard', function () {
    return view('pages.dashboard');
})->name('dashboard');

Route::get('/payment', function () {
    return view('pages.payment');
})->name('payment');

Route::get('/transfer', function () {
    return view('pages.transfer');
})->name('transfer');

Route::get('/beneficiaries', function () {
    return view('pages.beneficiaries');
})->name('beneficiaries');

Route::get('/settings', function () {
    return view('pages.settings');
})->name('settings');

Route::get('/profile', function () {
    return view('pages.profile');
})->name('profile');
