@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('home') }}" class="text-blue-600 hover:underline mb-4 inline-block">&larr; Volver</a>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="md:flex">
            @if($product->image_url)
                <div class="md:w-1/2">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-96 object-cover">
                </div>
            @else
                <div class="md:w-1/2 bg-gray-200 flex items-center justify-center h-96">
                    <span class="text-gray-400 text-xl">Sin imagen</span>
                </div>
            @endif

            <div class="md:w-1/2 p-8">
                <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>
                <p class="text-gray-600 mb-6">{{ $product->description }}</p>

                <div class="mb-4">
                    <span class="text-3xl font-bold text-green-600">${{ number_format($product->price, 2) }}</span>
                </div>

                <div class="mb-6">
                    @if($product->stock > 0)
                        <span class="text-green-600 font-semibold">En stock ({{ $product->stock }} disponibles)</span>
                    @else
                        <span class="text-red-600 font-semibold">Sin stock</span>
                    @endif
                </div>

                @if($product->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="flex items-center gap-4">
                            <label for="quantity" class="font-medium">Cantidad:</label>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 border rounded px-3 py-2">
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                                Agregar al carrito
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
