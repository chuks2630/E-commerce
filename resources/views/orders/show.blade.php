@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('orders.index') }}" class="text-blue-600 hover:text-blue-700 text-sm">
                ← Back to Orders
            </a>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">Order #{{ $order->order_number }}</h2>
        </div>
    </div>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <!-- Order Details -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Status Card -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-xl font-bold">Order Status</h3>
                            <span class="px-4 py-2 rounded-full text-sm font-medium
                                @if($order->status === 'completed') bg-green-100 text-green-800
                                @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                @elseif($order->status === 'paid') bg-purple-100 text-purple-800
                                @else bg-yellow-100 text-yellow-800
                                @endif
                            ">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-600">Order Date</p>
                                <p class="font-semibold">{{ $order->created_at->format('F d, Y') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Order Number</p>
                                <p class="font-semibold">{{ $order->order_number }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold mb-4">Order Items</h3>

                        <div class="space-y-4">
                            @foreach($order->items as $item)
                                <div class="flex gap-4 pb-4 border-b last:border-b-0 last:pb-0">
                                    <div class="w-20 h-20 bg-gray-200 rounded-lg flex-shrink-0 flex items-center justify-center overflow-hidden">
                                        @if($item->product->image_url)
                                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-gray-400 text-2xl">📦</span>
                                        @endif
                                    </div>

                                    <div class="flex-1">
                                        <h4 class="font-semibold text-lg mb-1">{{ $item->product->name }}</h4>
                                        <p class="text-sm text-gray-600 mb-2">{{ $item->product->description }}</p>
                                        <div class="flex items-center gap-4 text-sm">
                                            <span class="text-gray-600">Quantity: {{ $item->quantity }}</span>
                                            <span class="text-gray-600">Price: ${{ number_format($item->price, 2) }}</span>
                                        </div>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-lg font-bold text-blue-600">
                                            ${{ number_format($item->price * $item->quantity, 2) }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold mb-4">Shipping Address</h3>
                        @php
                            $address = json_decode($order->shipping_address, true);
                        @endphp
                        <div class="text-gray-700">
                            <p>{{ $address['address'] ?? 'N/A' }}</p>
                            <p>{{ $address['city'] ?? '' }}, {{ $address['state'] ?? '' }} {{ $address['zip'] ?? '' }}</p>
                            <p>{{ $address['country'] ?? '' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                        <h3 class="text-xl font-bold mb-4">Order Summary</h3>

                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>${{ number_format($order->total, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Shipping</span>
                                <span>Free</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Tax</span>
                                <span>$0.00</span>
                            </div>
                            <div class="border-t pt-3 flex justify-between text-xl font-bold">
                                <span>Total</span>
                                <span class="text-blue-600">${{ number_format($order->total, 2) }}</span>
                            </div>
                        </div>

                        @if($order->status === 'pending')
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                                <p class="text-sm text-yellow-800">
                                    ⏳ Payment pending. Please complete payment to process your order.
                                </p>
                            </div>
                        @elseif($order->status === 'paid')
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                                <p class="text-sm text-blue-800">
                                    ✓ Payment received. Your order is being prepared for shipment.
                                </p>
                            </div>
                        @elseif($order->status === 'processing')
                            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 mb-4">
                                <p class="text-sm text-purple-800">
                                    📦 Your order is being processed and will ship soon.
                                </p>
                            </div>
                        @elseif($order->status === 'completed')
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                                <p class="text-sm text-green-800">
                                    ✓ Order completed. Thank you for your purchase!
                                </p>
                            </div>
                        @elseif($order->status === 'cancelled')
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                                <p class="text-sm text-red-800">
                                    ✗ This order has been cancelled.
                                </p>
                            </div>
                        @endif

                        <a href="{{ route('products.index') }}" class="block w-full text-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="mt-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif
        </div>
    </div>
@endsection
