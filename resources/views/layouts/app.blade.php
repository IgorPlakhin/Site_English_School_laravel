<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Eng Site') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Eng Site</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('home') }}">Главная</a>
                <a class="nav-link" href="{{ route('about') }}">О нас</a>
                <a class="nav-link" href="{{ route('comments') }}">Комментарии</a>
                <a class="nav-link" href="{{ route('contacts') }}">Контакты</a>
                <a class="nav-link" href="{{ route('library') }}">Библиотека</a>
                <a class="nav-link" href="{{ route('test.start', 'english-level') }}">Тест</a>

            </div>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('login') }}">Войти</a>
                <a class="nav-link" href="{{ route('register.form') }}">Регистрация</a>
            </div>
        </div>
    </nav>


    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
