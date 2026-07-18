<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required']);

        Category::create([
            'name'      => $request->name,
            'slug'      => Str::slug($request->name),
            'is_active' => $request->is_active ?? 1,
        ]);

        return redirect()->route('admin.categories.index')
               ->with('success', 'Category add ho gayi!');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->update([
            'name'      => $request->name,
            'slug'      => Str::slug($request->name),
            'is_active' => $request->is_active ?? 1,
        ]);

        return redirect()->route('admin.categories.index')
               ->with('success', 'Category update ho gayi!');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return back()->with('success', 'Category delete ho gayi!');
    }
}