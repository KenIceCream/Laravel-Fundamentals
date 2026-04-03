<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; // ← Add this
use App\Http\Controllers\UserController;
use App\Http\Controllers\TrialController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/myname', function () {
    return "Ken L. Son";
});

Route::get('/home', function () {
    return view('homepage');
});

Route::get('/products', [ProductController::class, 'showProducts']);

Route::get('/users', [UserController::class, 'showUsers']);

Route::get('/trials', [TrialController::class, 'showTrial']);