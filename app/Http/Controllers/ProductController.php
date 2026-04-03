<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // ← Add this line

class ProductController extends Controller
{
    public function showProducts() {
        $products = Product::all();
        return view('products', [
            'products' => $products
        ]);
    }
}
