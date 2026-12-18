<x-layouts::app.sidebar>
    <flux:main>
        <div class="p-6">
            <h1 class="text-2xl font-bold mb-6">Editar producto</h1>

            <form action="{{ route('productos.update', $producto) }}" method="POST">
                @csrf
                @method('PUT')

                @include('productos.form')

                <button type="submit"
                    class="mt-4 px-4 py-2 bg-blue-600 text-white rounded">
                    Actualizar producto
                </button>
            </form>
        </div>
    </flux:main>
</x-layouts::app.sidebar>