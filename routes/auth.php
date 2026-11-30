<?php
use App\Http\Controllers\Auth0Controller;
use Illuminate\Support\Facades\Route;

// Login & daftar hanya lewat Auth0 (rute email/password bawaan Breeze dihapus)
Route::get('/login', fn () => view('auth.login'))->middleware('guest')->name('login');
Route::get('/register', fn () => redirect()->route('login'))->name('register');   // pendaftaran lewat tautan Sign up di halaman Auth0
Route::get('/auth0/redirect', [Auth0Controller::class, 'redirect'])->name('auth0.redirect');
Route::get('/auth0/callback', [Auth0Controller::class, 'callback'])->name('auth0.callback');
Route::post('/logout', [Auth0Controller::class, 'logout'])->middleware('auth')->name('logout');
