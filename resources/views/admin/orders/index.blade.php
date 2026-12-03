@extends('layouts.app')
@section('title', 'Заказы')
@section('content')
    <h1 class="text-2xl font-bold mb-4">Все заказы</h1>
    <form method="GET" class="mb-4 flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Поиск по ФИО"
               class="border rounded p-2 flex-1">
        <button class="btn-accent px-4 py-2 rounded">Искать</button>
    </form>
    <table class="w-full bg-white border rounded text-sm">
        <thead class="bg-extra">
            <tr>
                <th class="p-2 text-left">№</th>
                <th class="p-2 text-left">Дата</th>
                <th class="p-2 text-left">ФИО</th>
                <th class="p-2 text-left">Сумма</th>
                <th class="p-2"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $o)
                <tr class="border-t">
                    <td class="p-2">{{ $o->id }}</td>
                    <td class="p-2">{{ $o->order_date }}</td>
                    <td class="p-2">{{ $o->customer_name }}</td>
                    <td class="p-2">{{ number_format($o->total_amount, 0, '.', ' ') }} ₽</td>
                    <td class="p-2">
                        <a href="{{ route('admin.orders.show', $o) }}" class="text-[#70B2AF] underline">Открыть</a>
                        <a href="{{ route('admin.orders.edit', $o) }}" class="text-[#70B2AF] underline ml-2">Изм.</a>
                        <form method="POST" action="{{ route('admin.orders.destroy', $o) }}" class="inline"
                              onsubmit="return confirm('Удалить заказ?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 underline ml-2">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $orders->links() }}</div>
@endsection