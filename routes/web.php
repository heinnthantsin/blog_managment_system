<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;

Route::get('/', [PageController::class,'welcome'])->name('home');
Route::get('/dashboard', [PageController::class,'dashboard'])->name('dashboard');


Route::controller(PageController::class)->group(function () {
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/about','about')->name('about');
});


Route::prefix('user')->name('user.')
    ->controller(UserController::class)
    ->group(function () {
        Route::get('/', 'show')->name('list');
        Route::get('/create', 'index')->name('create-form');
        Route::get('/edit/{id}', 'edit')->name('edit-form');
        Route::get('/delete/{id}', 'destroy')->name('delete');
        Route::post('/create', 'store')->name('create');
        Route::post('/update/{id}', 'update')->name('update');
    });

