@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:text-blue-700 text-sm">
                ← Back to Orders
            </a>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">Order #{{ $order->order_number }}</h2>
        </div>
    </div>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <!-- Order Details -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Customer & Status -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-lg font-bold mb-4">Customer Information</h3>
                                <div class="space-y-2 text-sm">
                                    <div><span class="text-gray-600">Name:</span> <span class="font-semibold ml-2">{{ $order->user->name }}</span></div>
                                    <div><span class="text-gray-600">Email:</span> <span class="font-semibold ml-2">{{ $order->user->email }}</span></div>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold mb-4">Order Information</h3>
                                <div class="space-y-2 text-sm">
                                    <div><span class="text-gray-600">Order Date:</span> <span class="font-semibold ml-2">{{ $order->created_at->format('M d, Y h:i A') }}</span></div>
                                    <div><span class="text-gray-600">Order Number:</span> <span class="font-semibold ml-2">{{ $order->order_number }}</span></div>
                                </div>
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
                                        <div class="grid grid-cols-3 gap-2 text-sm">
                                            <div><span class="text-gray-600">Quantity:</span> <span class="font-semibold ml-1">{{ $item->quantity }}</span></div>
                                            <div><span class="text-gray-600">Price:</span> <span class="font-semibold ml-1">${{ number_format($item->price, 2) }}</span></div>
                                            <div><span class="text-gray-600">Subtotal:</span> <span class="font-semibold ml-1">${{ number_format($item->price * $item->quantity, 2) }}</span></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6 pt-4 border-t">
                            <div class="flex justify-between text-xl font-bold">
                                <span>Total</span>
                                <span class="text-blue-600">${{ number_format($order->total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold mb-4">Shipping Address</h3>
                        @php $address = json_decode($order->shipping_address, true); @endphp
                        <div class="text-gray-700">
                            <p class="font-medium">{{ $address['address'] ?? 'N/A' }}</p>
                            <p>{{ $address['city'] ?? '' }}, {{ $address['state'] ?? '' }} {{ $address['zip'] ?? '' }}</p>
                            <p>{{ $address['country'] ?? '' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Status Management -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                        <h3 class="text-xl font-bold mb-4">Order Status</h3>

                        <div class="mb-6">
                            <span class="block w-full text-center px-4 py-3 rounded-lg text-lg font-semibold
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

                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="mb-4">
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Change Status</label>
                                <select id="status" name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">Update Status</button>
                        </form>

                        <div class="mt-6 pt-6 border-t">
                            <h4 class="font-semibold mb-3">Status Transitions</h4>
                            <div class="space-y-2 text-sm text-gray-600">
                                <p>• Pending → Paid, Cancelled</p>
                                <p>• Paid → Processing, Cancelled</p>
                                <p>• Processing → Completed, Cancelled</p>
                                <p>• Completed → (final)</p>
                                <p>• Cancelled → (final)</p>
                            </div>
                        </div>

                        @if(in_array($order->status, ['pending', 'paid']))
                            <div class="mt-6 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <p class="text-xs text-yellow-800">⚠️ Cancelling will restore product stock</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="mt-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mt-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif
        </div>
    </div>
@endsection
