<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;

Route::get('/',[HomeController::class,'index'])->name('home');

Route::get('/contact',[HomeController::class,'Contact'])->name('contact');

Route::get('/account/register',[AccountController::class,'registration'])->name
('account.registration');

Route::post('/account/process-register',[AccountController::class,'processregistration'])->name
('account.processregistration');

Route::get('/account/login',[AccountController::class,'login'])->name
('account.login');

Route::post('/account/authenticate',[AccountController::class,'authenticate'])->name
('account.authenticate');

Route::get('/account/profile',[AccountController::class,'profile'])->name
('account.profile');