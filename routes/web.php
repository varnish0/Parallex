<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ViewController;

Route::get('/', [ViewController::class, 'index'])->name('home');
Route::get('/contact', [ViewController::class, 'contact'])->name('contact');
Route::get('/booking', [ViewController::class, 'booking'])->name('booking');
Route::get('/about', [ViewController::class, 'aboutUs'])->name('aboutUs');
Route::get('/museum', [ViewController::class, 'museum'])->name('museum');
Route::get('/usuario/login', [ViewController::class, 'usuarioLogin'])->name('usuario.login');
