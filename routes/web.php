<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/success', [App\Http\Controllers\HomeController::class, 'success'])->name('success');
Route::get('/product/download/{path}', function ($path) {
    if (!Storage::disk('public')->exists($path)) {
        abort(404, 'File not found.');
    }
    return Storage::disk('public')->download($path);
})->where('path', '.*')->name('product.download');


Route::get('/users',[HomeController::class,'users'])->name('users');
Route::get('/category',[CategoryController::class,'index'])->name('category');
