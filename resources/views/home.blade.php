@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<h1 class="text-3xl font-bold mb-4">Productos</h1>

@if(isset($categories) && $categories->isNotEmpty())
    <div class="flex flex-wrap gap-2 mb-8">
        <a href="{{ route('home') }}" class="px-4 py-2 rounded-full text-sm font-medium
            {{ !request('category') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100 border' }}">
            Todos
        </a>
        @foreach($categories as $category)
            <a href="{{ route('home', ['category' => $category->id]) }}"
                class="px-4 py-2 rounded-full text-sm font-medium
                {{ request('category') == $category->id ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100 border' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>
@endif

@if($products->isEmpty())
    <p class="text-gray-500">No hay productos disponibles.</p>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-400 text-lg">Sin imagen</span>
                    </div>
                @endif
                <div class="p-4">
                    @if($product->category)
                        <span class="text-xs text-blue-600 font-semibold uppercase">{{ $product->category->name }}</span>
                    @endif
                    <h2 class="text-lg font-semibold mb-2">
                        <a href="{{ route('products.show', $product) }}" class="text-gray-800 hover:text-blue-600">
                            {{ $product->name }}
                        </a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-2 line-clamp-2">{{ $product->description }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-xl font-bold text-green-600">${{ number_format($product->price, 2) }}</span>
                        <span class="text-sm text-gray-500">Stock: {{ $product->stock }}</span>
                    </div>
                    <form action="{{ route('cart.add') }}" method="POST" class="mt-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 border rounded px-2 py-1 mr-2">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                            Agregar
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
