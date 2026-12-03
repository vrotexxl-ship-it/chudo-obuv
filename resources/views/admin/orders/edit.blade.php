@extends('layouts.app')
@section('title', 'Редактирование заказа')
@section('content')
    <h1 class="text-2xl font-bold mb-4">Заказ №{{ $order->id }}</h1>
    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="bg-white border rounded p-4 max-w-lg">
        @csrf @method('PUT')
        <label class="block">ФИО
            <input type="text" name="customer_name" value="{{ $order->customer_name }}" required class="w-full border rounded p-2 mt-1">
        </label>
        <label class="block mt-2">Дата заказа
            <input type="date" name="order_date" value="{{ $order->order_date }}" required class="w-full border rounded p-2 mt-1">
        </label>
        <button class="btn-accent mt-4 px-4 py-2 rounded">Сохранить</button>
    </form>
@endsection