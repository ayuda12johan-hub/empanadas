<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::orderBy('tipo')->orderBy('nombre')->get();
        return view('admin.productos.index', compact('productos'));
    }

    public function create()
    {
        return view('admin.productos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'tipo'   => 'required|in:empanada,papa_rellena',
            'precio' => 'required|numeric|min:0',
            'activo' => 'nullable|boolean',
        ]);

        Producto::create([
            'nombre' => $request->nombre,
            'tipo'   => $request->tipo,
            'precio' => $request->precio,
            'activo' => $request->has('activo'),
        ]);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function edit(Producto $producto)
    {
        return view('admin.productos.edit', compact('producto'));
    }

    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'tipo'   => 'required|in:empanada,papa_rellena',
            'precio' => 'required|numeric|min:0',
            'activo' => 'nullable|boolean',
        ]);

        $producto->update([
            'nombre' => $request->nombre,
            'tipo'   => $request->tipo,
            'precio' => $request->precio,
            'activo' => $request->has('activo'),
        ]);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto)
    {
        if ($producto->tieneVentas()) {
            return redirect()->route('admin.productos.index')
                ->with('error', 'No se puede eliminar: el producto tiene ventas registradas.');
        }

        $producto->delete();

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
