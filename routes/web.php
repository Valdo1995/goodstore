<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PadelProductController;
use App\Http\Controllers\PadelController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\VenueFieldController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/product/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::post('/cart/add{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/remove/{id}', [CartController::class,'remove'])->name('cart.remove');

Route::get('/checkout', [CartController::class,'checkout'])->name('checkout');
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');

// Padel

Route::get('/padelproduct/{slug}', [PadelProductController::class, 'show'])->name('padel.show');
Route::get('/padelproduct' , [PadelController::class, 'index'])->name('padel.index');

// Booking

Route::get('/booking', [BookingController::class,  'index'])->name('booking.index');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

// Venue

Route::get('/venue/{slug}', [VenueController::class, 'show'])->name('venue.show');
Route::get('/venue', [VenueFieldController::class, 'index'])->name('venue.index');
