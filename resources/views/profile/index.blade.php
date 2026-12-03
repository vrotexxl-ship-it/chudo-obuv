@extends('layouts.app')
@section('title', 'Профиль')
@section('content')
    <h1 class="text-2xl font-bold mb-4">Профиль</h1>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-4">
        <form method="POST" action="{{ route('profile.update') }}" class="bg-white border rounded p-4">
            @csrf
            <h2 class="font-semibold mb-2">Личные данные</h2>
            <label class="block mt-2">Фамилия
                <input type="text" name="surname" value="{{ auth()->user()->surname }}" required
                       class="w-full border rounded p-2 mt-1">
            </label>
            <label class="block mt-2">Имя
                <input type="text" name="name" value="{{ auth()->user()->name }}" required
                       class="w-full border rounded p-2 mt-1">
            </label>
            <label class="block mt-2">Отчество
                <input type="text" name="patronymic" value="{{ auth()->user()->patronymic }}"
                       class="w-full border rounded p-2 mt-1">
            </label>
            <button type="submit" class="btn-accent mt-3 px-4 py-2 rounded">Сохранить</button>
        </form>

        <form method="POST" action="{{ route('profile.password') }}" class="bg-white border rounded p-4">
            @csrf
            <h2 class="font-semibold mb-2">Смена пароля</h2>
            <label class="block mt-2">Текущий пароль
                <input type="password" name="current_password" required class="w-full border rounded p-2 mt-1">
            </label>
            <label class="block mt-2">Новый пароль
                <input type="password" name="password" required class="w-full border rounded p-2 mt-1">
            </label>
            <label class="block mt-2">Повторите новый пароль
                <input type="password" name="password_confirmation" required class="w-full border rounded p-2 mt-1">
            </label>
            <button type="submit" class="btn-accent mt-3 px-4 py-2 rounded">Сменить пароль</button>
        </form>
    </div>
@endsection