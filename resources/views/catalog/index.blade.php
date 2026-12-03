@extends('layouts.app')

@section('title', 'Каталог — Чудо Обувь')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Каталог обуви</h1>

    @auth
        <form method="GET" action="{{ route('catalog.index') }}" class="flex flex-wrap gap-2 mb-6 bg-extra p-3 rounded">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Поиск по названию..."
                   class="border p-2 rounded flex-1 min-w-[200px]">

            <select name="category" class="border p-2 rounded">
                <option value="">Все категории</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>

            <select name="sort" class="border p-2 rounded">
                <option value="">Без сортировки</option>
                <option value="price_asc"  @selected(request('sort') === 'price_asc')>Цена ↑</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Цена ↓</option>
                <option value="name"       @selected(request('sort') === 'name')>По названию</option>
            </select>

            <button type="submit" class="btn-accent px-4 py-2 rounded">Применить</button>
        </form>
    @endauth

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($products as $product)
            @php $low = $product->isLowStock(); @endphp
            <div class="border rounded-lg p-3 flex flex-col {{ $low ? 'low-stock' : 'bg-white' }}">
                <a href="{{ route('catalog.show', $product) }}">
                    <img src="{{ asset('images/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-40 object-contain mb-2">
                </a>
                <div class="text-xs text-gray-700">{{ $product->category->name }} / {{ $product->category->subcategory }}</div>
                <h3 class="font-semibold text-sm mt-1">{{ $product->name }}</h3>
                <div class="text-xs text-gray-600">{{ $product->manufacturer }}</div>
                <div class="mt-2 font-bold text-lg">{{ number_format($product->price, 0, '.', ' ') }} ₽</div>
                <div class="text-xs mt-1">
                    В наличии: {{ $product->totalQuantity() }} шт.
                    @if($low) <span class="font-bold">— мало!</span> @endif
                </div>
                <a href="{{ route('catalog.show', $product) }}"
                   class="btn-accent text-center mt-2 py-1 rounded text-sm">Подробнее</a>
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
@endsection