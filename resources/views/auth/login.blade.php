@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <div class="mb-6 text-center">
        <h2 class="text-3xl font-bold text-gray-900">Welcome Back</h2>
        <p class="text-gray-600 mt-2">Sign in to your account</p>
    </div>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                class="w-full border rounded px-3 py-2 @error('email') border-red-500 @enderror"
            >
            @error('email')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Password</label>
            <input
                type="password"
                name="password"
                required
                class="w-full border rounded px-3 py-2 @error('password') border-red-500 @enderror"
            >
            @error('password')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember --}}
        <div class="mb-6 flex items-center">
            <input type="checkbox" name="remember" class="mr-2">
            <span class="text-sm text-gray-600">Remember me</span>
        </div>

        {{-- Submit --}}
        <button
            type="submit"
            class="w-full bg-blue-600 text-white py-3 rounded hover:bg-blue-700 font-semibold"
        >
            Sign In
        </button>

        {{-- Register --}}
        <p class="text-center text-sm text-gray-600 mt-4">
            Don’t have an account?
            <a href="{{ route('register') }}" class="text-blue-600 font-medium">
                Create one
            </a>
        </p>
@endsection
