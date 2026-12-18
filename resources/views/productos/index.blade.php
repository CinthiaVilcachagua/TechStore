
<x-layouts::app.sidebar>
    <flux:main>
        <div class="min-h-screen bg-gray-50 p-6 md:p-10">
            <div class="max-w-7xl mx-auto">

                <!-- Encabezado -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                    <div>
                        <p class="text-sm font-semibold text-blue-600 uppercase tracking-wider">
                            TechStore S.A.C.
                        </p>
                        <h1 class="text-3xl font-bold text-gray-900 mt-2">
                            Gestión de productos
                        </h1>
                        <p class="text-gray-500 mt-2">
                            Administra y controla los productos de tu inventario.
                        </p>
                    </div>

                    <a href="{{ route('productos.create') }}"
                       class="inline-flex items-center justify-center px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-sm transition">
                        + Nuevo producto
                    </a>
                </div>

                <!-- Mensaje -->
                @if(session('mensaje'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl">
                        {{ session('mensaje') }}
                    </div>
                @endif

                <!-- Tabla -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-800">
                            Inventario registrado
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Total de productos: {{ $productos->count() }}
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-5 py-4">Código</th>
                                    <th class="px-5 py-4">Producto</th>
                                    <th class="px-5 py-4">Categoría</th>
                                    <th class="px-5 py-4">Precio</th>
                                    <th class="px-5 py-4">Stock</th>
                                    <th class="px-5 py-4">Estado</th>
                                    <th class="px-5 py-4 text-center">Acciones</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                @forelse($productos as $producto)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-5 py-4 font-semibold text-gray-700">
                                            {{ $producto->codigo }}
                                        </td>
                                        <td class="px-5 py-4 font-medium text-gray-900">
                                            {{ $producto->nombre }}
                                        </td>
                                        <td class="px-5 py-4 text-gray-600">
                                            {{ $producto->categoria }}
                                        </td>
                                        <td class="px-5 py-4 font-semibold text-gray-800">
                                            S/ {{ number_format($producto->precio, 2) }}
                                        </td>
                                        <td class="px-5 py-4 text-gray-700">
                                            {{ $producto->stock }}
                                        </td>
                                        <td class="px-5 py-4">
                                            @if($producto->estado == 'Activo')
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                    Activo
                                                </span>
                                            @else
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                                    {{ $producto->estado }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-5 py-4">
                                            <div class="flex items-center justify-center gap-2">

                                                <!-- Editar -->
                                                <a href="{{ route('productos.edit', $producto) }}"
                                                   class="px-3 py-2 bg-sky-100 hover:bg-sky-200 text-sky-700 font-semibold rounded-lg transition">
                                                    Editar
                                                </a>

                                                <!-- Eliminar -->
                                                <form action="{{ route('productos.destroy', $producto) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('¿Estás seguro de eliminar este producto?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="px-3 py-2 bg-red-100 hover:bg-red-200 text-red-700 font-semibold rounded-lg transition">
                                                        Eliminar
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-5 py-12 text-center text-gray-500">
                                            Todavía no hay productos registrados.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <p class="text-center text-xs text-gray-400 mt-6">
                    TechStore S.A.C. — Sistema de gestión de inventario
                </p>

            </div>
        </div>
    </flux:main>
</x-layouts::app.sidebar>
