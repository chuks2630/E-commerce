@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-800">My Orders</h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($orders->isEmpty())
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <div class="text-6xl mb-4">📦</div>
                    <h3 class="text-xl font-semibold mb-2">No orders yet</h3>
                    <p class="text-gray-600 mb-6">Start shopping to create your first order</p>
                    <a href="{{ route('products.index') }}" class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Browse Products
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                            <div class="p-6">
                                <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">
                                            Order #{{ $order->order_number }}
                                        </h3>
                                        <p class="text-sm text-gray-600">
                                            Placed on {{ $order->created_at->format('M d, Y') }}
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-4">
                                        <span class="px-3 py-1 rounded-full text-sm font-medium
                                            @if($order->status === 'completed') bg-green-100 text-green-800
                                            @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                            @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                            @elseif($order->status === 'paid') bg-purple-100 text-purple-800
                                            @else bg-yellow-100 text-yellow-800
                                            @endif
                                        ">
                                            {{ ucfirst($order->status) }}
                                        </span>

                                        <span class="text-xl font-bold text-blue-600">
                                            ${{ number_format($order->total, 2) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="border-t pt-4">
                                    <div class="space-y-2 mb-4">
                                        @foreach($order->items->take(3) as $item)
                                            <div class="flex items-center gap-3">
                                                <div class="w-12 h-12 bg-gray-200 rounded flex-shrink-0 flex items-center justify-center">
                                                    @if($item->product->image_url)
                                                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover rounded">
                                                    @else
                                                        <span class="text-gray-400 text-xl">📦</span>
                                                    @endif
                                                </div>
                                                <div class="flex-1">
                                                    <p class="font-medium text-sm">{{ $item->product->name }}</p>
                                                    <p class="text-xs text-gray-600">Quantity: {{ $item->quantity }}</p>
                                                </div>
                                                <span class="text-sm font-semibold">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                            </div>
                                        @endforeach

                                        @if($order->items->count() > 3)
                                            <p class="text-sm text-gray-600 pl-15">
                                                + {{ $order->items->count() - 3 }} more item(s)
                                            </p>
                                        @endif
                                    </div>

                                    <a 
                                        href="{{ route('orders.show', $order) }}" 
                                        class="inline-block px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium"
                                    >
                                        View Details →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
