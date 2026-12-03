@extends('layouts.app')
@section('title', "Заказ №{$order->id}")
@section('content')
    <h1 class="text-2xl font-bold mb-2">Заказ №{{ $order->id }}</h1>
    <p class="text-gray-700 mb-4">Дата: {{ $order->order_date }} | ФИО: {{ $order->customer_name }}</p>

    <table class="w-full bg-white border rounded">
        <thead class="bg-extra">
            <tr>
                <th class="p-3 text-left">Товар</th>
                <th class="p-3 text-left">Размер</th>
                <th class="p-3 text-left">Кол-во</th>
                <th class="p-3 text-left">Цена</th>
                <th class="p-3 text-left">Сумма</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr class="border-t">
                    <td class="p-3">{{ $item->stockItem->product->name }}</td>
                    <td class="p-3">{{ $item->stockItem->size->value }}</td>
                    <td class="p-3">{{ $item->quantity }}</td>
                    <td class="p-3">{{ number_format($item->price, 0, '.', ' ') }} ₽</td>
                    <td class="p-3">{{ number_format($item->price * $item->quantity, 0, '.', ' ') }} ₽</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="border-t bg-extra font-bold">
                <td colspan="4" class="p-3 text-right">Итого:</td>
                <td class="p-3">{{ number_format($order->total_amount, 0, '.', ' ') }} ₽</td>
            </tr>
        </tfoot>
    </table>
@endsection