<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    // Home Page
    public function home()
    {
        $featuredProducts = Product::where('is_active', true)
                           ->where('is_featured', true)
                           ->with('category')
                           ->latest()
                           ->take(8)
                           ->get();

        $categories = Category::where('is_active', true)
                     ->withCount('products')
                     ->get();

        return view('home', compact('featuredProducts', 'categories'));
    }

    // Shop Page
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)->with('category');

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        if ($request->sort == 'price_low') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort == 'price_high') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }

        $products   = $query->paginate(12);
        $categories = Category::where('is_active', true)->get();

        return view('shop.index', compact('products', 'categories'));
    }

    // Product Detail
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
                   ->where('is_active', true)
                   ->firstOrFail();

        $related = Product::where('category_id', $product->category_id)
                   ->where('id', '!=', $product->id)
                   ->take(4)->get();

        return view('shop.show', compact('product', 'related'));
    }
}