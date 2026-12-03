<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->orderByDesc('order_date')
            ->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        return view('orders.create');
    }

    public function store(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('cart.index')->with('error', 'Корзина пуста');

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($cart, $data) {
            $total = 0;
            $itemsToCreate = [];
            foreach ($cart as $stockItemId => $qty) {
                $stockItem = StockItem::with('product')->lockForUpdate()->find($stockItemId);
                if (!$stockItem || $stockItem->quantity < $qty) {
                    throw new \Exception("Недостаточно товара: {$stockItem->product->name}");
                }
                $total += $stockItem->product->price * $qty;
                $itemsToCreate[] = ['stockItem' => $stockItem, 'qty' => $qty];
            }

            $order = Order::create([
                'user_id'       => auth()->id(),
                'customer_name' => $data['customer_name'],
                'order_date'    => now()->toDateString(),
                'total_amount'  => $total,
            ]);

            foreach ($itemsToCreate as $row) {
                OrderItem::create([
                    'order_id'      => $order->id,
                    'stock_item_id' => $row['stockItem']->id,
                    'quantity'      => $row['qty'],
                    'price'         => $row['stockItem']->product->price,
                ]);
                $row['stockItem']->decrement('quantity', $row['qty']);
            }

            session()->forget('cart');
        });

        return redirect()->route('orders.index')->with('success', 'Заказ оформлен');
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) abort(403);
        $order->load('items.stockItem.product', 'items.stockItem.size');
        return view('orders.show', compact('order'));
    }
}