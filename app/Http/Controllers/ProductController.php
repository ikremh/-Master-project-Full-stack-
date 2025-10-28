<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; 
use App\Models\Review; 

class ProductController extends Controller
{
  
    public function index()
    {
        $products = Product::all(); 
        return view('products.index', compact('products'));
    }

   
    public function show(Product $product)
    {
        $averageRating = Review::where('product_id', $product->id)
                             ->where('is_approved', true) 
                             ->avg('rating');
                             
        $reviewCount = Review::where('product_id', $product->id)
                           ->where('is_approved', true)
                           ->count();

        $reviews = Review::where('product_id', $product->id)
                         ->where('is_approved', true)
                         ->with('user') 
                         ->latest()
                         ->get();
                         
        return view('products.show', [
            'product' => $product,
            'averageRating' => round($averageRating, 1), 
            'reviewCount' => $reviewCount,
            'reviews' => $reviews,
        ]);
    }
}