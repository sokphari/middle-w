<?php

use App\Http\Controllers\UserController;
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
Route::controller(UserController::class)->group(function(){
    Route::get('/login','showLogin')->name('login');
    Route::post('/login','login')->name('login.post');
    Route::get('/register','showRegister')->name('register');
    Route::post('/register','register')->name('register.post');
});
route::get('/',function(){
    return view('user.index');
});
Route::middleware('auth')->group(function(){
    Route::get('/dashboard',[UserController::class,'renderDashboard']);
});
