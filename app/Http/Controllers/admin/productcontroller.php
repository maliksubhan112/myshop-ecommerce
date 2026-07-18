<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'category_id' => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'description' => 'required',
        ]);

        $data             = $request->all();
        $data['slug']     = Str::slug($request->name);
        $data['is_active']   = $request->has('is_active') ? 1 : 0;
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;

        // Image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                             ->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
               ->with('success', 'Product add ho gaya!');
    }

    public function edit($id)
    {
        $product    = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->all();
        $data['is_active']   = $request->has('is_active') ? 1 : 0;
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;

        // Nayi image upload
        if ($request->hasFile('image')) {
            // Purani image delete karo
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')
                             ->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
               ->with('success', 'Product update ho gaya!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Image bhi delete karo
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return back()->with('success', 'Product delete ho gaya!');
    }
}