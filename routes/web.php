<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::controller(UserController::class)->group(function () {
    Route::get('/cadastro', 'index');
    Route::post('/cadastro', 'store');
    Route::post('/login', 'login');
    Route::get('/home', 'home')->middleware('auth');
    Route::post('/add-balance', 'addBalance')->middleware('auth');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->middleware('auth')->name('logout');
