@extends('layouts.app')
@section('title', 'Оформление заказа')
@section('content')
    <h1 class="text-2xl font-bold mb-4">Оформление заказа</h1>
    <form method="POST" action="{{ route('orders.store') }}" class="bg-white border rounded p-4 max-w-lg">
        @csrf
        <label class="block font-medium">ФИО получателя</label>
        <input type="text" name="customer_name" value="{{ auth()->user()->fullName() }}" required
               class="w-full border rounded p-2 mt-1">
        <button type="submit" class="btn-accent mt-4 px-4 py-2 rounded">Подтвердить заказ</button>
    </form>
@endsection