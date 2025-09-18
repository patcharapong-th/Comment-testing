<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('login');
});

Route::get('/sign_up', function () {
    return view('sign_up');
});

Route::get('/', [ProductController::class, 'list'])->name('home');

Route::get('/create_product', function () {
    return view('create_product');
});

Route::post('/signup', [UserController::class, 'signUp']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout']);

Route::get('/list', [ProductController::class, 'list']);

Route::middleware(['auth'])->group(function () {

    Route::post('/comments', [CommentController::class, 'create']);
    Route::post('/create_product', [ProductController::class, 'create']);
});
