@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <a href="{{ route('catalog.index') }}" class="text-[#70B2AF] hover:underline">&larr; Назад в каталог</a>

    <div class="mt-4 grid md:grid-cols-2 gap-6">
        <div class="border rounded-lg p-4 bg-white flex items-center justify-center">
            <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="max-h-96">
        </div>
        <div>
            <div class="text-sm text-gray-600">{{ $product->category->name }} / {{ $product->category->subcategory }}</div>
            <h1 class="text-2xl font-bold mt-1">{{ $product->name }}</h1>
            <div class="text-gray-700 mt-1">Производитель: {{ $product->manufacturer }}</div>
            <div class="text-3xl font-bold mt-4">{{ number_format($product->price, 0, '.', ' ') }} ₽</div>

            <p class="mt-4 text-sm text-gray-700">{{ $product->description }}</p>
            <p class="mt-2 text-sm text-gray-700"><strong>Состав:</strong> {{ $product->composition }}</p>

            <h3 class="font-semibold mt-4">Доступные размеры:</h3>
            <div class="flex flex-wrap gap-2 mt-2">
                @foreach($product->stockItems as $item)
                    @if($item->quantity > 0)
                        <form method="POST" action="{{ route('cart.add', $item) }}">
                            @csrf
                            <button type="submit"
                                    class="border rounded px-3 py-1 hover:bg-[#D2F6E7]">
                                {{ $item->size->value }} <span class="text-xs">({{ $item->quantity }})</span>
                            </button>
                        </form>
                    @else
                        <span class="border rounded px-3 py-1 text-gray-400 line-through">
                            {{ $item->size->value }}
                        </span>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@endsection