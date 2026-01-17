@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-800">Admin Dashboard</h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                @php
                    $totalOrders = \App\Models\Order::count();
                    $pendingOrders = \App\Models\Order::where('status', 'pending')->count();
                    $totalRevenue = \App\Models\Order::whereIn('status', ['paid', 'processing', 'completed'])->sum('total');
                    $totalProducts = \App\Models\Product::count();
                @endphp

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total Orders</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $totalOrders }}</p>
                        </div>
                        <div class="text-4xl">📦</div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Pending Orders</p>
                            <p class="text-3xl font-bold text-yellow-600">{{ $pendingOrders }}</p>
                        </div>
                        <div class="text-4xl">⏳</div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total Revenue</p>
                            <p class="text-3xl font-bold text-green-600">${{ number_format($totalRevenue, 2) }}</p>
                        </div>
                        <div class="text-4xl">💰</div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total Products</p>
                            <p class="text-3xl font-bold text-blue-600">{{ $totalProducts }}</p>
                        </div>
                        <div class="text-4xl">🏷️</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h3 class="text-xl font-bold mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                        <span class="text-2xl">📋</span>
                        <div>
                            <p class="font-semibold text-blue-900">Manage Orders</p>
                            <p class="text-sm text-blue-700">View and update order status</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="flex items-center gap-3 p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition">
                        <span class="text-2xl">⏰</span>
                        <div>
                            <p class="font-semibold text-yellow-900">Pending Orders</p>
                            <p class="text-sm text-yellow-700">{{ $pendingOrders }} orders awaiting action</p>
                        </div>
                    </a>

                    <a href="{{ route('products.index') }}" class="flex items-center gap-3 p-4 bg-green-50 rounded-lg hover:bg-green-100 transition">
                        <span class="text-2xl">🛍️</span>
                        <div>
                            <p class="font-semibold text-green-900">View Products</p>
                            <p class="text-sm text-green-700">Browse product catalog</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold mb-4">Recent Orders</h3>

                @php
                    $recentOrders = \App\Models\Order::with(['user', 'items'])
                        ->latest()
                        ->take(10)
                        ->get();
                @endphp

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($recentOrders as $order)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                            #{{ $order->order_number }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-sm">{{ $order->user->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td class="px-6 py-4 text-sm font-semibold">${{ number_format($order->total, 2) }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if($order->status === 'completed') bg-green-100 text-green-800
                                            @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                            @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                            @elseif($order->status === 'paid') bg-purple-100 text-purple-800
                                            @else bg-yellow-100 text-yellow-800
                                            @endif
                                        ">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">No orders yet</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($recentOrders->count() >= 10)
                    <div class="mt-4 text-center">
                        <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                            View All Orders →
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
