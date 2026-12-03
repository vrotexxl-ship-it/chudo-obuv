@extends('layouts.app')
@section('title', 'Управление товарами')
@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Товары</h1>
        <a href="{{ route('admin.products.create') }}" class="btn-accent px-4 py-2 rounded">+ Добавить</a>
    </div>

    <table class="w-full bg-white border rounded text-sm">
        <thead class="bg-extra">
            <tr>
                <th class="p-2 text-left">ID</th>
                <th class="p-2 text-left">Название</th>
                <th class="p-2 text-left">Категория</th>
                <th class="p-2 text-left">Производитель</th>
                <th class="p-2 text-left">Цена</th>
                <th class="p-2 text-left">Остаток</th>
                <th class="p-2"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                <tr class="border-t {{ $p->isLowStock() ? 'low-stock' : '' }}">
                    <td class="p-2">{{ $p->id }}</td>
                    <td class="p-2">{{ $p->name }}</td>
                    <td class="p-2">{{ $p->category->name }} / {{ $p->category->subcategory }}</td>
                    <td class="p-2">{{ $p->manufacturer }}</td>
                    <td class="p-2">{{ number_format($p->price, 0, '.', ' ') }} ₽</td>
                    <td class="p-2">{{ $p->totalQuantity() }}</td>
                    <td class="p-2 whitespace-nowrap">
                        <a href="{{ route('admin.products.edit', $p) }}" class="text-[#70B2AF] underline">Изменить</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="inline"
                              onsubmit="return confirm('Удалить?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 underline ml-2">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $products->links() }}</div>
@endsection