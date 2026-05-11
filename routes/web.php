<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{id}/{category?}', [BookController::class, 'show']);

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// This one just SHOWS the form — no middleware
Route::get('/restricted', function () {
    return view('restricted');
});

// This one CHECKS the age when form is submitted
Route::get('/restricted/enter', function () {
    return view('restricted');
})->middleware(App\Http\Middleware\CheckAgeMiddleware::class);