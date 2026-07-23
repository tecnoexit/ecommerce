<div class="grid grid-cols-1 gap-4">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
        <input type="text" name="name" id="name" required
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            value="{{ old('name', $product->name ?? '') }}">
    </div>

    <div>
        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Categoría</label>
        <select name="category_id" id="category_id"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Sin categoría</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
        <textarea name="description" id="description" rows="3"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Precio *</label>
            <input type="number" name="price" id="price" required min="0" step="0.01"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                value="{{ old('price', $product->price ?? '0') }}">
        </div>
        <div>
            <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stock *</label>
            <input type="number" name="stock" id="stock" required min="0"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                value="{{ old('stock', $product->stock ?? '0') }}">
        </div>
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Imagen del producto</label>
        @if(!empty($product) && $product->image)
            <div class="mb-2">
                <img src="{{ $product->image_url }}" class="w-32 h-32 object-cover rounded border">
            </div>
        @endif
        <input type="file" name="image" id="image" accept="image/*"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <p class="text-xs text-gray-500 mt-1">JPG, PNG. Máximo 2MB. Deja vacío para mantener la actual.</p>
    </div>
</div>
