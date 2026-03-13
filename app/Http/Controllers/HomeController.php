<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::active()->get();
        $products = Product::with('category')->available()->take(8)->get();
        
        return view('home.index', compact('categories', 'products'));
    }

    public function products()
    {
        $categories = Category::active()->get();
        $products = Product::with('category')->available()->paginate(12);
        
        return view('home.products', compact('categories', 'products'));
    }

    public function productsByCategory($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        $categories = Category::active()->get();
        $products = Product::with('category')
            ->where('category_id', $categoryId)
            ->available()
            ->paginate(12);
        
        return view('home.products', compact('categories', 'products', 'category'));
    }

    public function productDetail($id)
    {
        $product = Product::with('category')->findOrFail($id);
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $id)
            ->available()
            ->take(4)
            ->get();
        
        return view('home.product-detail', compact('product', 'relatedProducts'));
    }

    public function about()
    {
        return view('home.about');
    }

    public function contact()
    {
        return view('home.contact');
    }
}
