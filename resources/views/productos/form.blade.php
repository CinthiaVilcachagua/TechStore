
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Código del producto</label>
        <input type="text" name="codigo" value="{{ old('codigo', $producto->codigo ?? '') }}"
            placeholder="Ej. TEC-001"
            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
        @error('codigo') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre del producto</label>
        <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre ?? '') }}"
            placeholder="Nombre del producto"
            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
        @error('nombre') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Categoría</label>
        <input type="text" name="categoria" value="{{ old('categoria', $producto->categoria ?? '') }}"
            placeholder="Ej. Tecnología"
            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
        @error('categoria') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Precio (S/)</label>
        <input type="number" step="0.01" min="0.01" name="precio"
            value="{{ old('precio', $producto->precio ?? '') }}"
            placeholder="0.00"
            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
        @error('precio') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Stock disponible</label>
        <input type="number" min="0" name="stock"
            value="{{ old('stock', $producto->stock ?? '') }}"
            placeholder="Cantidad"
            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
        @error('stock') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Estado</label>
        <select name="estado"
            class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
            <option value="">Seleccionar estado</option>
            <option value="Activo" @selected(old('estado', $producto->estado ?? '') == 'Activo')>Activo</option>
            <option value="Inactivo" @selected(old('estado', $producto->estado ?? '') == 'Inactivo')>Inactivo</option>
        </select>
        @error('estado') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

</div>
