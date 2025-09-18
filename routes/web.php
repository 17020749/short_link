<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShortUrlController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [ShortUrlController::class, 'list'])->name('shorturl.list');

// Trang form tạo mới
Route::get('/create', [ShortUrlController::class, 'create'])->name('shorturl.create');
Route::post('/shorten', [ShortUrlController::class, 'store'])->name('shorturl.store');

// Xem chi tiết 1 link
Route::get('/u/{code}', [ShortUrlController::class, 'show'])->name('shorturl.show');

// Redirect
Route::get('/r/{code}', [ShortUrlController::class, 'redirect'])->name('shorturl.redirect');