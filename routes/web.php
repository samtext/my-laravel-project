<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/transactions', function () {
    return view('transactions');
});
Route::get('/send money', function () {
    return view('send money');
});
Route::get('/withdraw', function () {
    return view('withdraw');
});
Route::get('/settings', function () {
    return view('settings');
});
Route::get('/profile', function () {
    return view('profile');
});
Route::get('/dashboard', function () {
    return view('dashboard');
});
Route::get('/buyairtime', function () {
    return view('buyairtime');
});








