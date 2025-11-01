<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home-1');
})->name('home');

Route::get('index-2', function () {
    return view('index-2');
})->name('index-2');

Route::get('about-us', function () {
    return view('about-us');
})->name('about');

Route::get('calculate', function () {
    return view('calculate');
})->name('calculate');

Route::get('career', function () {
    return view('career');
})->name('career');

Route::get('career-single', function () {
    return view('career-single');
})->name('career-single');

Route::get('contact-us', function () {
    return view('contact-us');
})->name('contact');

Route::get('history', function () {
    return view('history');
})->name('history');

Route::get('home-1', function () {
    return view('home-1');
})->name('home-1');

Route::get('home-2', function () {
    return view('home-2');
})->name('home-2');

Route::get('home-3', function () {
    return view('home-3');
})->name('home-3');

Route::get('home-4', function () {
    return view('home-4');
})->name('home-4');

Route::get('home-5', function () {
    return view('home-5');
})->name('home-5');

Route::get('home-6', function () {
    return view('home-6');
})->name('home-6');

Route::get('home-7', function () {
    return view('home-7');
})->name('home-7');

Route::get('login', function () {
    return view('login');
})->name('login');

Route::get('lost-password', function () {
    return view('lost-password');
})->name('lost-password');

Route::get('news', function () {
    return view('news');
})->name('news');

Route::get('news-single', function () {
    return view('news-single');
})->name('news-single');

Route::get('pricing', function () {
    return view('pricing');
})->name('pricing');

Route::get('project', function () {
    return view('project');
})->name('project');

Route::get('project-single', function () {
    return view('project-single');
})->name('project-single');

Route::get('register', function () {
    return view('register');
})->name('register');

Route::get('service', function () {
    return view('service');
})->name('service');

Route::get('service-single-1', function () {
    return view('service-single-1');
})->name('service-single-1');

Route::get('service-single-2', function () {
    return view('service-single-2');
})->name('service-single-2');

Route::get('service-single-3', function () {
    return view('service-single-3');
})->name('service-single-3');

Route::get('team', function () {
    return view('team');
})->name('team');

Route::get('team-single', function () {
    return view('team-single');
})->name('team-single');

Route::get('tracking', function () {
    return view('tracking');
})->name('tracking');

Route::get('404-page', function () {
    return view('404-page');
})->name('404-page');





use App\Http\Controllers\RegisterController;

Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');


use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('home-1');
})->name('home');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');




use App\Http\Controllers\ContactController;

Route::get('/contact-us', [ContactController::class, 'showForm'])->name('contact.form');
Route::post('/contact-submit', [ContactController::class, 'submit'])->name('contact.submit');


use App\Http\Controllers\GoogleController;

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
