@extends('layouts.guest')

@section('content')
    <h1 class="text-2xl font-bold text-center mb-6">Вход в систему</h1>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block font-medium">Логин</label>
            <input type="text" name="login" value="{{ old('login') }}" required
                   class="w-full border rounded p-2 mt-1 focus:outline-none focus:ring-2 focus:ring-[#70B2AF]">
        </div>
        <div>
            <label class="block font-medium">Пароль</label>
            <input type="password" name="password" required
                   class="w-full border rounded p-2 mt-1 focus:outline-none focus:ring-2 focus:ring-[#70B2AF]">
        </div>
        <label class="flex items-center">
            <input type="checkbox" name="remember" class="mr-2"> Запомнить меня
        </label>
        <button type="submit" class="w-full btn-accent p-2 rounded font-semibold">Войти</button>
    </form>

    <p class="text-sm text-center mt-4">
        Нет аккаунта?
        <a href="{{ route('register') }}" class="text-[#70B2AF] font-medium">Зарегистрироваться</a>
    </p>
@endsection