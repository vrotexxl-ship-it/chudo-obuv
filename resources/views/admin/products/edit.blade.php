@extends('layouts.app')
@section('title', 'Редактирование товара')
@section('content')
    <h1 class="text-2xl font-bold mb-4">Редактировать: {{ $product->name }}</h1>
    <form method="POST" action="{{ route('admin.products.update', $product) }}" class="bg-white border rounded p-4 max-w-xl">
        @method('PUT')
        @include('admin.products._form')
        <button class="btn-accent mt-4 px-4 py-2 rounded">Обновить</button>
    </form>
@endsection