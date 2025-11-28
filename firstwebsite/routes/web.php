<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\DB;


use App\Http\Controllers\UserController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AwardPointController;


//read db 

//$games = DB::table('games')->get();


//get route example


Route::get('/', [HomeController::class, 'index'])->name('home');

//parameters using route

Route::get('/about', function () {
    return view('about');
})->name('about');


Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/user', function () {
    return view('user');
})->name('user');





//Games route 

Route::get('/games', [GameController::class, 'index'])->name('games.index');


Route::get('/games/{id}', [GameController::class, 'show_detail'])->name('games.show');
Route::get('/games/{gameId}/{categoryId}', [GameController::class, 'showPoints'])->name('games.showPoints');


//Award Points route 
Route::post('/award_points/{game}/{category}/vote', [AwardPointController::class, 'vote'])->name('award_points.vote');

Route::get('/award_points/{gameId}/{categoryId}', [AwardPointController::class, 'showPoints'])->name('award_points.showPoints');



// CRUD de usuarios
Route::resource('users', UserController::class);

Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');


//New controlls 


//The first, the gets, are for showing the forms
//The posts are for sending the forms

Route::middleware('guest')->controller(UserController::class)->group(function () {
    Route::get('/register',  'showRegister')->name('show.register');
    Route::get('/login', 'showLogin')->name('show.login');
    Route::post('/register', 'register')->name('register');
    Route::post('/login', 'login')->name('login');
});



Route::middleware('auth')->controller(UserController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout','logout')->name('logout');
});






////

