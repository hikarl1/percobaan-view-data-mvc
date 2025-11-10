<?php
use Illuminate\Support\Facades\Route;
// 1. Import ProductController di bagian atas
use App\Http\Controllers\ProductController;
Route::get('/', function () {
return view('welcome');
});
// 2. Tambahkan Route baru
// Saat URL '/products' diakses, panggil method 'index' di 'ProductController'
Route::get('/products', [ProductController::class, 'index']);