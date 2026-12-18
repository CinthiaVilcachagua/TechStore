<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductoController extends Controller
{
    // LISTAR PRODUCTOS
    public function index()
    {
        $productos = Producto::latest()->get();

        return view('productos.index', compact('productos'));
    }

    // MOSTRAR FORMULARIO DE REGISTRO
    public function create()
    {
        return view('productos.create');
    }

    // GUARDAR PRODUCTO
    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:50|unique:productos,codigo',
            'nombre' => 'required|string|max:100',
            'categoria' => 'required|string|max:80',
            'precio' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
            'estado' => 'required|string|max:30',
        ]);

        Producto::create($request->all());

        return redirect()->route('productos.index')
            ->with('mensaje', 'Producto registrado correctamente.');
    }

    // MOSTRAR FORMULARIO DE EDICIÓN
    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    // ACTUALIZAR PRODUCTO
    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'codigo' => [
                'required',
                'string',
                'max:50',
                Rule::unique('productos', 'codigo')->ignore($producto->id),
            ],
            'nombre' => 'required|string|max:100',
            'categoria' => 'required|string|max:80',
            'precio' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
            'estado' => 'required|string|max:30',
        ]);

        $producto->update($request->all());

        return redirect()->route('productos.index')
            ->with('mensaje', 'Producto actualizado correctamente.');
    }

    // ELIMINAR PRODUCTO
    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('mensaje', 'Producto eliminado correctamente.');
    }
}
