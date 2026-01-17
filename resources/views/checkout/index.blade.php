@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-800">Checkout</h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                <div class="grid gap-6 lg:grid-cols-3">
                    <!-- Checkout Form -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Shipping Information -->
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h3 class="text-xl font-bold mb-6">Shipping Information</h3>

                            <div class="space-y-4">
                                <div>
                                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                                        Street Address *
                                    </label>
                                    <input 
                                        type="text" 
                                        id="address"
                                        name="address" 
                                        value="{{ old('address') }}"
                                        required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('address') border-red-500 @enderror"
                                    >
                                    @error('address')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="city" class="block text-sm font-medium text-gray-700 mb-2">
                                            City *
                                        </label>
                                        <input 
                                            type="text" 
                                            id="city"
                                            name="city" 
                                            value="{{ old('city') }}"
                                            required
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('city') border-red-500 @enderror"
                                        >
                                        @error('city')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="state" class="block text-sm font-medium text-gray-700 mb-2">
                                            State/Province *
                                        </label>
                                        <input 
                                            type="text" 
                                            id="state"
                                            name="state" 
                                            value="{{ old('state') }}"
                                            required
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('state') border-red-500 @enderror"
                                        >
                                        @error('state')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="zip" class="block text-sm font-medium text-gray-700 mb-2">
                                            ZIP/Postal Code *
                                        </label>
                                        <input 
                                            type="text" 
                                            id="zip"
                                            name="zip" 
                                            value="{{ old('zip') }}"
                                            required
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('zip') border-red-500 @enderror"
                                        >
                                        @error('zip')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="country" class="block text-sm font-medium text-gray-700 mb-2">
                                            Country *
                                        </label>
                                        <input 
                                            type="text" 
                                            id="country"
                                            name="country" 
                                            value="{{ old('country', 'Nigeria') }}"
                                            required
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('country') border-red-500 @enderror"
                                        >
                                        @error('country')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method (Placeholder) -->
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h3 class="text-xl font-bold mb-4">Payment Method</h3>
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <p class="text-blue-800">
                                    💳 Payment integration will be added here (Paystack/flutterwave)
                                </p>
                                <p class="text-sm text-blue-600 mt-2">
                                    For demo purposes, orders will be created with "pending" status
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                            <h3 class="text-xl font-bold mb-4">Order Summary</h3>

                            <div class="space-y-3 mb-6 max-h-64 overflow-y-auto">
                                @foreach($items as $item)
                                    <div class="flex justify-between text-sm">
                                        <div class="flex-1">
                                            <p class="font-medium">{{ $item->product->name }}</p>
                                            <p class="text-gray-600">Qty: {{ $item->quantity }}</p>
                                        </div>
                                        <span class="font-semibold">${{ number_format($item->subtotal, 2) }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="border-t pt-4 space-y-2 mb-6">
                                <div class="flex justify-between text-gray-600">
                                    <span>Subtotal</span>
                                    <span>${{ number_format($total, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Shipping</span>
                                    <span>Free</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Tax</span>
                                    <span>$0.00</span>
                                </div>
                                <div class="border-t pt-2 flex justify-between text-xl font-bold">
                                    <span>Total</span>
                                    <span class="text-blue-600">${{ number_format($total, 2) }}</span>
                                </div>
                            </div>

                            <button 
                                type="submit" 
                                class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold transition"
                            >
                                Place Order
                            </button>

                            <p class="text-xs text-gray-500 text-center mt-4">
                                By placing your order, you agree to our terms and conditions
                            </p>
                        </div>
                    </div>
                </div>
            </form>

            @if(session('error'))
                <div class="mt-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif
        </div>
    </div>
@endsection
