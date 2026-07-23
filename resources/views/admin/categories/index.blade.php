@extends('layouts.app')

@section('title', 'Admin - Categorías')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Categorías</h1>
        <div class="flex gap-4">
            <a href="{{ route('admin.products.index') }}" class="text-gray-600 hover:text-gray-900">Productos</a>
            <a href="{{ route('admin.orders') }}" class="text-gray-600 hover:text-gray-900">Pedidos</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Nueva categoría</h2>
        <form action="{{ route('admin.categories.store') }}" method="POST" class="flex gap-4">
            @csrf
            <input type="text" name="name" required placeholder="Nombre de la categoría"
                class="flex-1 border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                value="{{ old('name') }}">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Crear
            </button>
        </form>
        @error('name')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if($categories->isEmpty())
            <div class="p-6 text-center text-gray-500">No hay categorías.</div>
        @else
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Slug</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Productos</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($categories as $category)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium">
                                <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ $category->name }}" required
                                        class="border rounded px-2 py-1 text-sm w-48 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <button type="submit" class="text-blue-600 hover:underline text-sm">Guardar</button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $category->slug }}</td>
                            <td class="px-6 py-4 text-sm">{{ $category->products_count }}</td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('¿Eliminar categoría?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-sm">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
