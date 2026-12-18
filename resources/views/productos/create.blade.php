<x-layouts::app.sidebar>
    <flux:main>
        <div class="min-h-screen bg-gray-50 p-6 md:p-10">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <p class="text-sm font-semibold text-blue-600 uppercase tracking-wider">
                TechStore S.A.C.
            </p>
            <h1 class="text-3xl font-bold text-gray-900 mt-2">
                Registrar producto
            </h1>
            <p class="text-gray-500 mt-2">
                Completa los datos para agregar un nuevo producto al inventario.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
            <form action="{{ route('productos.store') }}" method="POST">
                @csrf
                @include('productos.form')

                <div class="flex justify-end gap-3 mt-8 pt-6 border-t">
                    <a href="{{ route('productos.index') }}"
                       class="px-5 py-3 rounded-xl border border-gray-300 text-gray-700 font-semibold">
                        Cancelar
                    </a>
                    <button type="submit"
                       class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow-sm">
                        Guardar producto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
    </flux:main>
</x-layouts::app.sidebar>