@extends('layouts.app')
@section('title', 'Новый товар')
@section('content')
    <h1 class="text-2xl font-bold mb-4">Добавить товар</h1>
    <form method="POST" action="{{ route('admin.products.store') }}" class="bg-white border rounded p-4 max-w-xl">
        @include('admin.products._form')
        <button class="btn-accent mt-4 px-4 py-2 rounded">Сохранить</button>
    </form>
@endsection