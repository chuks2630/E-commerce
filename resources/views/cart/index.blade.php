@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('header')
    <h2 class="text-2xl font-bold text-gray-800">Shopping Cart</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

        @if($items->isEmpty())
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <div class="text-6xl mb-4">🛒</div>
                <h3 class="text-xl font-semibold mb-2">Your cart is empty</h3>
                <p class="text-gray-600 mb-6">Start shopping to add items to your cart</p>
                <a href="{{ route('products.index') }}"
                   class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Browse Products
                </a>
            </div>
        @else
            <div class="grid gap-6 lg:grid-cols-3">

                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-4">
                    @foreach($items as $item)
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <div class="flex gap-4">

                                <div class="w-24 h-24 bg-gray-200 rounded-lg flex-shrink-0 flex items-center justify-center">
                                    @if($item->product->image_url)
                                        <img src="{{ $item->product->image_url }}"
                                             alt="{{ $item->product->name }}"
                                             class="w-full h-full object-cover rounded-lg">
                                    @else
                                        <span class="text-gray-400 text-3xl">📦</span>
                                    @endif
                                </div>

                                <div class="flex-1">
                                    <h3 class="font-semibold text-lg mb-1">
                                        {{ $item->product->name }}
                                    </h3>

                                    <p class="text-blue-600 font-bold mb-3">
                                        {{ $item->product->formatted_price }}
                                    </p>

                                    <div class="flex items-center gap-4">

                                        <form action="{{ route('cart.update', $item) }}"
                                              method="POST"
                                              class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')

                                            <label class="text-sm text-gray-600">Qty:</label>
                                            <input
                                                type="number"
                                                name="quantity"
                                                value="{{ $item->quantity }}"
                                                min="1"
                                                max="{{ $item->product->stock }}"
                                                class="w-20 px-2 py-1 border border-gray-300 rounded">

                                            <button type="submit"
                                                    class="text-sm text-blue-600 hover:text-blue-700">
                                                Update
                                            </button>
                                        </form>

                                        <form action="{{ route('cart.destroy', $item) }}"
                                              method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-sm text-red-600 hover:text-red-700">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <div class="font-bold text-lg">
                                        ${{ number_format($item->subtotal, 2) }}
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                        <h3 class="text-xl font-bold mb-4">Order Summary</h3>

                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>

                            <div class="flex justify-between text-gray-600">
                                <span>Shipping</span>
                                <span>Free</span>
                            </div>

                            <div class="border-t pt-3 flex justify-between text-xl font-bold">
                                <span>Total</span>
                                <span class="text-blue-600">
                                    ${{ number_format($total, 2) }}
                                </span>
                            </div>
                        </div>

                        @auth
                            <a href="{{ route('checkout.index') }}"
                               class="block w-full text-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                                Proceed to Checkout
                            </a>
                        @else
                            <div class="space-y-2">
                                <a href="{{ route('login') }}"
                                   class="block w-full text-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                                    Login to Checkout
                                </a>

                                <a href="{{ route('register') }}"
                                   class="block w-full text-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-semibold">
                                    Create Account
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>

            </div>
        @endif

    </div>
</div>
@endsection
