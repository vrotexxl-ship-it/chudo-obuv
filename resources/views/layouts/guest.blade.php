<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Чудо Обувь</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Calibri', sans-serif; background-color: #FFFFFF; }
        .btn-accent { background-color: #70B2AF; color: white; }
        .btn-accent:hover { opacity: 0.9; }
        .bg-extra { background-color: #D2F6E7; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-extra">
    <div class="w-full max-w-md p-6 bg-white rounded-lg shadow">
        @yield('content')
    </div>
</body>
</html>