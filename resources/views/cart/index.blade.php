@extends('layouts.app')

@section('title', 'Carrito de compras')

@section('content')
<h1 class="text-3xl font-bold mb-8">Carrito de compras</h1>

@if(empty($products))
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <p class="text-gray-500 text-lg mb-4">Tu carrito está vacío</p>
        <a href="{{ route('home') }}" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Ver productos
        </a>
    </div>
@else
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Precio</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($products as $item)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($item['product']->image_url)
                                    <img src="{{ $item['product']->image_url }}" class="w-16 h-16 object-cover rounded mr-4">
                                @else
                                    <div class="w-16 h-16 bg-gray-200 rounded mr-4 flex items-center justify-center">
                                        <span class="text-gray-400 text-xs">Sin img</span>
                                    </div>
                                @endif
                                <div>
                                    <a href="{{ route('products.show', $item['product']) }}" class="font-medium text-gray-800 hover:text-blue-600">
                                        {{ $item['product']->name }}
                                    </a>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">${{ number_format($item['product']->price, 2) }}</td>
                        <td class="px-6 py-4">
                            <form action="{{ route('cart.update') }}" method="POST" class="flex items-center">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock }}" class="w-20 border rounded px-2 py-1">
                                <button type="submit" class="ml-2 text-blue-600 hover:text-blue-800 text-sm">Actualizar</button>
                            </form>
                        </td>
                        <td class="px-6 py-4 font-semibold">${{ number_format($item['subtotal'], 2) }}</td>
                        <td class="px-6 py-4">
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-50">
                <tr>
                    <td colspan="3" class="px-6 py-4 text-right font-bold text-lg">Total:</td>
                    <td class="px-6 py-4 font-bold text-lg text-green-600">${{ number_format($total, 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <div class="px-6 py-4 border-t">
            <a href="{{ route('cart.checkout') }}" class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700 font-semibold">
                Proceder al pago
            </a>
            <a href="{{ route('home') }}" class="ml-4 text-gray-600 hover:text-gray-900">
                Seguir comprando
            </a>
        </div>
    </div>
@endif
@endsection
