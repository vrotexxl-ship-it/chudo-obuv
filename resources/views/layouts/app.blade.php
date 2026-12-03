<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Чудо Обувь')</title>
    <link rel="icon" href="{{ asset('images/favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Calibri', sans-serif; background-color: #FFFFFF; }
        .btn-accent { background-color: #70B2AF; color: white; transition: 0.2s; }
        .btn-accent:hover { opacity: 0.9; }
        .bg-extra { background-color: #D2F6E7; }
        .low-stock { background-color: #FF8080 !important; }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <header class="bg-extra shadow-sm">
        <div class="container mx-auto flex items-center gap-4 p-4">
            <a href="{{ route('catalog.index') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Чудо Обувь" class="h-12 w-auto">
                <span class="text-xl font-bold">Чудо Обувь</span>
            </a>
            <nav class="ml-auto flex items-center gap-3 text-sm">
                @auth
                    <a href="{{ route('orders.index') }}" class="hover:underline">Мои заказы</a>
                    <a href="{{ route('profile') }}" class="hover:underline">Профиль</a>
                    @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                        <a href="{{ route('admin.orders.index') }}" class="hover:underline">Управление заказами</a>
                    @endif
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.products.index') }}" class="hover:underline">Товары</a>
                    @endif
                    <span class="text-gray-600">{{ auth()->user()->fullName() }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-accent px-3 py-1 rounded">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-accent px-3 py-1 rounded">Войти</a>
                    <a href="{{ route('register') }}" class="btn-accent px-3 py-1 rounded">Регистрация</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container mx-auto flex-1 p-4">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-extra text-center p-4 text-sm text-gray-700">
        © {{ date('Y') }} Торговая компания «Чудо Обувь»
    </footer>
</body>
</html>