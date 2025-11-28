<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\Fresheat_Controller;
use App\Http\Controllers\OrderController;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;

//* Make Routes Here--------------

Route::get('/', [Fresheat_Controller::class, 'index'])->name('home');
Route::get('/about', [Fresheat_Controller::class, 'about'])->name('about');
Route::get('/menu', [Fresheat_Controller::class, 'menu'])->name('menu');
Route::get('/blog', [Fresheat_Controller::class, 'blog'])->name('blog');
Route::get('/contact', [Fresheat_Controller::class, 'contact'])->name('book');
Route::get('/items', [Fresheat_Controller::class, 'items'])->name('backend.item');
Route::get('/single_item', [Fresheat_Controller::class, 'single'])->name('backend.single');
Route::get('/chicken_pasta', [Fresheat_Controller::class, 'pasta'])->name('backend.pasta');
Route::get('/chicken_pizza', [Fresheat_Controller::class, 'pizza'])->name('backend.pizza');
Route::get('/chicken_noodles', [Fresheat_Controller::class, 'noodles'])->name('backend.noodles');
// Order submit Auth ===========//
Route::get('/order', [OrderController::class, 'order'])->name('order');
Route::post('/order_store', [OrderController::class, 'order_store'])->name('order.store');

// Table booking ============//
Route::post('/reserve', [BookingController::class, 'booking_store'])->name('reserve');
// Customer Authentication =============//


// =========  checkout rout ==========//
