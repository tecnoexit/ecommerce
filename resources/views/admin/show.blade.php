@extends('layouts.app')

@section('title', 'Admin - Pedido #' . $order->id)

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('admin.orders') }}" class="text-blue-600 hover:underline mb-4 inline-block">&larr; Volver a pedidos</a>

    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-3xl font-bold">Pedido #{{ $order->id }}</h1>
                <p class="text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="flex items-center gap-2">
                @csrf
                @method('PATCH')
                <select name="status" class="border rounded px-3 py-2">
                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pendiente</option>
                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completado</option>
                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                </select>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                    Actualizar
                </button>
            </form>
        </div>

        <div class="grid grid-cols-2 gap-8 mb-8">
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Datos del cliente</h3>
                <p><span class="font-medium">Nombre:</span> {{ $order->customer_name }}</p>
                <p><span class="font-medium">Celular:</span> {{ $order->customer_phone }}</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Estado</h3>
                <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                    @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                    @elseif($order->status === 'completed') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800 @endif">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>

        <h3 class="font-semibold text-gray-700 mb-4">Productos</h3>
        <table class="w-full mb-6">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Precio</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($order->items as $item)
                    <tr>
                        <td class="px-4 py-3">{{ $item->product->name ?? 'Producto eliminado' }}</td>
                        <td class="px-4 py-3">${{ number_format($item->price, 2) }}</td>
                        <td class="px-4 py-3">{{ $item->quantity }}</td>
                        <td class="px-4 py-3 font-semibold">${{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-50">
                <tr>
                    <td colspan="3" class="px-4 py-3 text-right font-bold">Total:</td>
                    <td class="px-4 py-3 font-bold text-green-600 text-lg">${{ number_format($order->total, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
