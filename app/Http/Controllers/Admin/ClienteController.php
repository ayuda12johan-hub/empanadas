<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::where('numero_documento', '!=', '0000000000')
            ->orderBy('nombre')->get();
        return view('admin.clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('admin.clientes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo_documento'    => 'required|in:CC,NIT,Pasaporte,CE',
            'numero_documento'  => 'required|string|max:30|unique:clientes,numero_documento',
            'nombre'            => 'required|string|max:150',
            'direccion'         => 'nullable|string|max:200',
            'ciudad'            => 'nullable|string|max:100',
            'telefono'          => 'nullable|string|max:20',
        ]);

        Cliente::create($request->only([
            'tipo_documento', 'numero_documento', 'nombre',
            'direccion', 'ciudad', 'telefono'
        ]));

        return redirect()->route('admin.clientes.index')
            ->with('success', 'Cliente creado correctamente.');
    }

    public function edit(Cliente $cliente)
    {
        if ($cliente->esMostrador()) {
            return redirect()->route('admin.clientes.index')
                ->with('error', 'El cliente de mostrador no se puede editar.');
        }
        return view('admin.clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        if ($cliente->esMostrador()) {
            return redirect()->route('admin.clientes.index')
                ->with('error', 'El cliente de mostrador no se puede editar.');
        }

        $request->validate([
            'tipo_documento'    => 'required|in:CC,NIT,Pasaporte,CE',
            'numero_documento'  => 'required|string|max:30|unique:clientes,numero_documento,' . $cliente->id,
            'nombre'            => 'required|string|max:150',
            'direccion'         => 'nullable|string|max:200',
            'ciudad'            => 'nullable|string|max:100',
            'telefono'          => 'nullable|string|max:20',
        ]);

        $cliente->update($request->only([
            'tipo_documento', 'numero_documento', 'nombre',
            'direccion', 'ciudad', 'telefono'
        ]));

        return redirect()->route('admin.clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->esMostrador()) {
            return redirect()->route('admin.clientes.index')
                ->with('error', 'El cliente de mostrador no se puede eliminar.');
        }

        if ($cliente->tieneVentas()) {
            return redirect()->route('admin.clientes.index')
                ->with('error', 'No se puede eliminar: el cliente tiene compras registradas.');
        }

        $cliente->delete();

        return redirect()->route('admin.clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }
}
