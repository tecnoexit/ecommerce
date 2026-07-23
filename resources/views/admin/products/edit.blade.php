@extends('layouts.app')

@section('title', 'Admin - Editar ' . $product->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('admin.products.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">&larr; Volver</a>

    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold mb-6">Editar producto</h1>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.products._form')
            <button type="submit" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 font-semibold">
                Guardar cambios
            </button>
        </form>
    </div>
</div>
@endsection
