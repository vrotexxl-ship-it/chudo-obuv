@extends('layouts.app')
@section('title', 'Мои заказы')
@section('content')
    <h1 class="text-2xl font-bold mb-4">Мои заказы</h1>
    @if($orders->isEmpty())
        <p>Заказов пока нет.</p>
    @else
        <table class="w-full text-left bg-white border rounded">
            <thead class="bg-extra">
                <tr>
                    <th class="p-3">№</th>
                    <th class="p-3">Дата</th>
                    <th class="p-3">ФИО</th>
                    <th class="p-3">Сумма</th>
                    <th class="p-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr class="border-t">
                        <td class="p-3">{{ $order->id }}</td>
                        <td class="p-3">{{ $order->order_date }}</td>
                        <td class="p-3">{{ $order->customer_name }}</td>
                        <td class="p-3">{{ number_format($order->total_amount, 0, '.', ' ') }} ₽</td>
                        <td class="p-3"><a href="{{ route('orders.show', $order) }}" class="text-[#70B2AF] underline">Подробнее</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection