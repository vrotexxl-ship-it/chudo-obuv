<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        // Загружаем все товары (их всего 31, так что память не пострадает)
        $products = Product::with('category', 'stockItems')->get();

        if (auth()->check()) {
            // 1. Поиск (в PHP, игнорируя регистр)
            if ($request->filled('search')) {
                $search = mb_strtolower(trim($request->search));
                $products = $products->filter(function ($product) use ($search) {
                    return mb_strpos(mb_strtolower($product->name), $search) !== false;
                });
            }

            // 2. Фильтр по категории
            if ($request->filled('category')) {
                $category = trim($request->category);
                $products = $products->filter(function ($product) use ($category) {
                    return $product->category && $product->category->name === $category;
                });
            }

            // 3. Сортировка
            if ($request->filled('sort')) {
                match($request->sort) {
                    'price_asc'  => $products = $products->sortBy('price'),
                    'price_desc' => $products = $products->sortByDesc('price'),
                    'name'       => $products = $products->sortBy('name'),
                    default      => $products = $products->sortBy('id'),
                };
            } else {
                $products = $products->sortBy('id');
            }
        } else {
            $products = $products->sortBy('id');
        }

        // 4. Ручная пагинация (по 12 штук)
        $page = $request->input('page', 1);
        $perPage = 12;
        $total = $products->count();
        
        $paginatedProducts = $products->slice(($page - 1) * $perPage, $perPage)->values();

        $products = new LengthAwarePaginator(
            $paginatedProducts,
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $categories = Category::select('name')->distinct()->pluck('name');

        return view('catalog.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('category', 'stockItems.size');
        return view('catalog.show', compact('product'));
    }
}