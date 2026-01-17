@extends('layouts.app')

@section('header')
    <div class="flex items-center gap-2">
        <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Products
        </a>
    </div>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="grid md:grid-cols-2 gap-8 p-8">
                    <!-- Product Image -->
                    <div class="aspect-square bg-gray-200 rounded-lg flex items-center justify-center overflow-hidden">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-gray-400 text-9xl">📦</span>
                        @endif
                    </div>

                    <!-- Product Details -->
                    <div class="flex flex-col">
                        <h1 class="text-3xl font-bold text-gray-900 mb-4">
                            {{ $product->name }}
                        </h1>
                        
                        <div class="mb-6">
                            <span class="text-4xl font-bold text-blue-600">
                                {{ $product->formatted_price }}
                            </span>
                        </div>

                        <div class="mb-6">
                            @if($product->is_available)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    ✓ In Stock ({{ $product->stock }} available)
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                    Out of Stock
                                </span>
                            @endif
                        </div>

                        <div class="mb-8">
                            <h2 class="text-lg font-semibold mb-2">Description</h2>
                            <p class="text-gray-700 leading-relaxed">
                                {{ $product->description ?? 'No description available.' }}
                            </p>
                        </div>

                        <!-- Add to Cart Form -->
                        <form action="{{ route('cart.store') }}" method="POST" class="mt-auto">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="flex gap-4 items-end">
                                <div>
                                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                                        Quantity
                                    </label>
                                    <input 
                                        type="number"
                                        id="quantity"
                                        name="quantity"
                                        value="1"
                                        min="1"
                                        max="{{ $product->stock }}"
                                        class="w-24 px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                        @if(!$product->is_available) disabled @endif
                                    >
                                </div>

                                <button 
                                    type="submit"
                                    class="flex-1 px-8 py-3 bg-blue-600 text-white text-lg font-semibold rounded-lg hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition"
                                    @if(!$product->is_available) disabled @endif
                                >
                                    {{ $product->is_available ? 'Add to Cart' : 'Out of Stock' }}
                                </button>
                            </div>
                        </form>

                        @if(session('success'))
                            <div class="mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="mt-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                                {{ session('error') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
