@extends('layouts.guest')

@section('content')
    <h1 class="text-2xl font-bold text-center mb-6">Регистрация</h1>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-3">
        @csrf
        <div>
            <label class="block font-medium">Фамилия</label>
            <input type="text" name="surname" value="{{ old('surname') }}" required
                   class="w-full border rounded p-2 mt-1">
        </div>
        <div>
            <label class="block font-medium">Имя</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full border rounded p-2 mt-1">
        </div>
        <div>
            <label class="block font-medium">Отчество</label>
            <input type="text" name="patronymic" value="{{ old('patronymic') }}"
                   class="w-full border rounded p-2 mt-1">
        </div>
        <div>
            <label class="block font-medium">Логин</label>
            <input type="text" name="login" value="{{ old('login') }}" required
                   class="w-full border rounded p-2 mt-1">
        </div>
        <div>
            <label class="block font-medium">Пароль</label>
            <input type="password" name="password" required
                   class="w-full border rounded p-2 mt-1">
        </div>
        <div>
            <label class="block font-medium">Повторите пароль</label>
            <input type="password" name="password_confirmation" required
                   class="w-full border rounded p-2 mt-1">
        </div>
        <button type="submit" class="w-full btn-accent p-2 rounded font-semibold">Зарегистрироваться</button>
    </form>

    <p class="text-sm text-center mt-4">
        Уже есть аккаунт?
        <a href="{{ route('login') }}" class="text-[#70B2AF] font-medium">Войти</a>
    </p>
@endsection