<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('id')->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'name'         => 'required|string|max:255',
            'manufacturer' => 'required|string|max:255',
            'image'        => 'nullable|string|max:255',
            'description'  => 'nullable|string',
            'composition'  => 'nullable|string',
            'price'        => 'required|numeric|min:0',
        ]);
        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Товар создан');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'name'         => 'required|string|max:255',
            'manufacturer' => 'required|string|max:255',
            'image'        => 'nullable|string|max:255',
            'description'  => 'nullable|string',
            'composition'  => 'nullable|string',
            'price'        => 'required|numeric|min:0',
        ]);
        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Товар обновлён');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Товар удалён');
    }
}