<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'E-Commerce'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

        <!-- Logo -->
        <div class="mb-6">
            <a href="{{ route('products.index') }}" class="text-3xl font-bold text-blue-600">
                🛒 E-Commerce
            </a>
        </div>

        <!-- Card -->
        <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-lg rounded-lg">
            @yield('content')
        </div>

        <!-- Footer -->
        <div class="mt-6 text-center text-sm text-gray-600">
            <a href="{{ route('products.index') }}" class="hover:text-gray-900">
                ← Back to Products
            </a>
        </div>

    </div>
</body>
</html>
