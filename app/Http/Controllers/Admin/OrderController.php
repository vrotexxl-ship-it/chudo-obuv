<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query();
        if ($request->filled('search')) {
            $query->where('customer_name', 'like', '%' . $request->search . '%');
        }
        $orders = $query->orderByDesc('order_date')->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.stockItem.product', 'items.stockItem.size');
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        // Только администратор может редактировать заказы
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Только администратор может редактировать заказы');
        }

        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        // Только администратор может редактировать заказы
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Только администратор может редактировать заказы');
        }

        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'order_date'    => 'required|date',
        ]);
        $order->update($data);
        return redirect()->route('admin.orders.index')->with('success', 'Заказ обновлён');
    }

    public function destroy(Order $order)
    {
        // Удалять могут и менеджеры, и админы (по ТЗ)
        $order->delete();
        return back()->with('success', 'Заказ удалён');
    }
}