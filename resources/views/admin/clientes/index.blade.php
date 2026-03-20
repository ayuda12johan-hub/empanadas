@extends('layouts.app')
@section('title', 'Gestión de Clientes')

@section('content')
<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
    <h1 style="font-size:1.4rem; color:#922b21; font-weight:800;">👥 Gestión de Clientes</h1>
    <a href="{{ route('admin.clientes.create') }}" class="btn btn-primary">+ Nuevo Cliente</a>
</div>

<div class="card">
    @if($clientes->isEmpty())
        <p style="text-align:center; color:#aaa; padding:30px 0;">No hay clientes registrados aún.</p>
    @else
    <table>
        <thead>
            <tr>
                <th>Documento</th>
                <th>Nombre</th>
                <th>Ciudad</th>
                <th>Teléfono</th>
                <th>Compras</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $c)
            <tr>
                <td><span class="badge badge-blue">{{ $c->tipo_documento }}</span> {{ $c->numero_documento }}</td>
                <td><strong>{{ $c->nombre }}</strong></td>
                <td>{{ $c->ciudad ?? '—' }}</td>
                <td>{{ $c->telefono ?? '—' }}</td>
                <td>
                    <span class="badge {{ $c->tieneVentas() ? 'badge-green' : 'badge-red' }}">
                        {{ $c->ventas->count() }} venta(s)
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.clientes.edit', $c) }}" class="btn btn-warning btn-sm">✏️ Editar</a>

                    @if(!$c->tieneVentas())
                    <form method="POST" action="{{ route('admin.clientes.destroy', $c) }}" style="display:inline"
                          onsubmit="return confirm('¿Eliminar al cliente «{{ $c->nombre }}»?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">🗑️ Eliminar</button>
                    </form>
                    @else
                    <span class="badge badge-red" title="Tiene compras" style="cursor:default;">🔒 Con compras</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
