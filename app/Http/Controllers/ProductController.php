<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('search')) {
            $keyword = $request->input('search');

            // Kita gunakan Grouping (function) agar logika OR tidak berantakan
            $query->where(function($q) use ($keyword) {
                $q->where('name', 'LIKE', "%{$keyword}%")
                  ->orWhere('description', 'LIKE', "%{$keyword}%")
                  // Tambahan: Cari berdasarkan ID
                  // intval($keyword) mengubah "001" menjadi angka 1 agar cocok dengan database
                  ->orWhere('id', intval($keyword)); 
            });
        }

        $products = $query->get();

        return view('welcome', compact('products'));
    }
}