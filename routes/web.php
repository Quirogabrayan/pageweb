<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\loginController;
use App\Http\Controllers\PostController;


use App\Http\Controllers\InicioController;



Route::get('/', [InicioController::class, 'index']);
Route::post('/contacto', [InicioController::class, 'contacto']);

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');;


Route::get('login', [loginController::class, 'create'])->name('login');
Route::post('login', [loginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');

Route::post('logout', [loginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/dashboard', function () {
    return view('auth.dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('posts', PostController::class);
});




