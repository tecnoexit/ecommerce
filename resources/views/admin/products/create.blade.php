@extends('layouts.app')

@section('title', 'Admin - Nuevo producto')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('admin.products.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">&larr; Volver</a>

    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold mb-6">Crear producto</h1>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.products._form')
            <button type="submit" class="mt-4 bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 font-semibold">
                Crear producto
            </button>
        </form>
    </div>
</div>
@endsection
