<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product; // <-- 1. Import Model Product
class ProductController extends Controller
{
// Method untuk menampilkan semua produk
public function index()
{
// 2. Ambil semua data dari tabel products melalui Model
$products = Product::all();
// 3. Kirim data 'products' ke View 'products.index'
return view('products.index', ['products' => $products]);
}
}