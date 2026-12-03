@extends('layouts.app')

@section('title', 'Корзина')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Корзина</h1>

    @if(empty($items))
        <p>Корзина пуста. <a href="{{ route('catalog.index') }}" class="text-[#70B2AF] underline">В каталог</a></p>
    @else
        <div class="bg-white border rounded">
            <table class="w-full text-left">
                <thead class="bg-extra">
                    <tr>
                        <th class="p-3">Товар</th>
                        <th class="p-3">Размер</th>
                        <th class="p-3">Цена</th>
                        <th class="p-3">Кол-во</th>
                        <th class="p-3">Сумма</th>
                        <th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $row)
                        @php $s = $row['stockItem']; @endphp
                        <tr class="border-t">
                            <td class="p-3">{{ $s->product->name }}</td>
                            <td class="p-3">{{ $s->size->value }}</td>
                            <td class="p-3">{{ number_format($s->product->price, 0, '.', ' ') }} ₽</td>
                            <td class="p-3">
                                <form method="POST" action="{{ route('cart.update', $s) }}" class="flex gap-1">
                                    @csrf
                                    <input type="number" name="qty" value="{{ $row['qty'] }}" min="0" max="{{ $s->quantity }}"
                                           class="border rounded w-16 p-1">
                                    <button type="submit" class="text-xs underline">OK</button>
                                </form>
                            </td>
                            <td class="p-3">{{ number_format($s->product->price * $row['qty'], 0, '.', ' ') }} ₽</td>
                            <td class="p-3">
                                <form method="POST" action="{{ route('cart.remove', $s) }}">
                                    @csrf
                                    <button type="submit" class="text-red-600 text-sm">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t bg-extra font-bold">
                        <td colspan="4" class="p-3 text-right">Итого:</td>
                        <td colspan="2" class="p-3">{{ number_format($total, 0, '.', ' ') }} ₽</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @auth
            <a href="{{ route('orders.create') }}" class="btn-accent inline-block mt-4 px-4 py-2 rounded">Оформить заказ</a>
        @else
            <p class="mt-4">Чтобы оформить заказ, <a href="{{ route('login') }}" class="text-[#70B2AF] underline">войдите</a>.</p>
        @endauth
    @endif
@endsection