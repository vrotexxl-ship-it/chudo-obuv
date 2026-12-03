<?php

namespace App\Http\Controllers;

use App\Models\StockItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart  = session('cart', []);
        $items = [];
        $total = 0;
        foreach ($cart as $stockItemId => $qty) {
            $stockItem = StockItem::with('product', 'size')->find($stockItemId);
            if (!$stockItem) continue;
            $items[] = ['stockItem' => $stockItem, 'qty' => $qty];
            $total  += $stockItem->product->price * $qty;
        }
        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, StockItem $stockItem)
    {
        $qty  = max(1, (int) $request->input('qty', 1));
        $cart = session('cart', []);
        $current = $cart[$stockItem->id] ?? 0;
        $new     = $current + $qty;
        if ($new > $stockItem->quantity) {
            return back()->with('error', 'Недостаточно товара на складе');
        }
        $cart[$stockItem->id] = $new;
        session(['cart' => $cart]);
        return redirect()->route('cart.index')->with('success', 'Товар добавлен в корзину');
    }

    public function update(Request $request, StockItem $stockItem)
    {
        $qty  = max(0, (int) $request->input('qty', 0));
        $cart = session('cart', []);
        if ($qty === 0) {
            unset($cart[$stockItem->id]);
        } elseif ($qty <= $stockItem->quantity) {
            $cart[$stockItem->id] = $qty;
        }
        session(['cart' => $cart]);
        return back();
    }

    public function remove(StockItem $stockItem)
    {
        $cart = session('cart', []);
        unset($cart[$stockItem->id]);
        session(['cart' => $cart]);
        return back();
    }
}