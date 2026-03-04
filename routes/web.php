<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/maintenance', function () {
    return view('maintenance');
})->name('maintenance');

Route::get('/energie-solaire', function () {
    return view('energie-solaire');
})->name('energie-solaire');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/partners', function () {
    return view('partners');
})->name('partners');

Route::get('/projects', function () {
    return view('projects');
})->name('projects');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');
