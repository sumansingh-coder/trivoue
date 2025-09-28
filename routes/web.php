<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

use App\Http\Controllers\ContactController;

Route::get('/', [HomeController::class, 'index']);


Route::get('/service', function () {
    return view('pages.service');   // service.blade.php
});

Route::get('/careers', function () {
    return view('pages.careers');   // careers.blade.php
});

Route::get('/about', function () {
    return view('pages.about');   // about.blade.php
});

Route::get('/contact', function () {
    return view('pages.contact');   // contact.blade.php
});


Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');

Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
