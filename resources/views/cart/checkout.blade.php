@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<h1 class="text-3xl font-bold mb-8">Finalizar compra</h1>

<div class="md:flex gap-8">
    <div class="md:w-2/3">
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-semibold mb-4">Datos de contacto</h2>
            <form action="{{ route('cart.placeOrder') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-1">Nombre completo *</label>
                        <input type="text" name="customer_name" id="customer_name" required
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            value="{{ old('customer_name') }}">
                        @error('customer_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-1">Celular *</label>
                        <input type="tel" name="customer_phone" id="customer_phone" required
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            value="{{ old('customer_phone') }}" placeholder="Ej: 555-123-4567">
                        @error('customer_phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="mt-6 w-full bg-green-600 text-white py-3 rounded hover:bg-green-700 font-semibold text-lg">
                    Confirmar pedido - ${{ number_format($total, 2) }}
                </button>
            </form>
        </div>
    </div>

    <div class="md:w-1/3">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold mb-4">Resumen del pedido</h2>
            <div class="divide-y divide-gray-200">
                @foreach($products as $item)
                    <div class="py-3 flex justify-between">
                        <div>
                            <p class="font-medium">{{ $item['product']->name }}</p>
                            <p class="text-sm text-gray-500">x{{ $item['quantity'] }}</p>
                        </div>
                        <span class="font-semibold">${{ number_format($item['product']->price * $item['quantity'], 2) }}</span>
                    </div>
                @endforeach
            </div>
            <div class="border-t mt-4 pt-4">
                <div class="flex justify-between font-bold text-lg">
                    <span>Total</span>
                    <span class="text-green-600">${{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>

        <a href="{{ route('cart.index') }}" class="mt-4 inline-block text-gray-600 hover:text-gray-900">
            &larr; Volver al carrito
        </a>
    </div>
</div>
@endsection
