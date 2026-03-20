@extends('layouts.app')
@section('title', 'Gestión de Productos')

@section('content')
<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
    <h1 style="font-size:1.4rem; color:#922b21; font-weight:800;">📦 Gestión de Productos</h1>
    <a href="{{ route('admin.productos.create') }}" class="btn btn-primary">+ Nuevo Producto</a>
</div>

<div class="card">
    @if($productos->isEmpty())
        <p style="text-align:center; color:#aaa; padding:30px 0;">No hay productos registrados aún.</p>
    @else
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td><strong>{{ $p->nombre }}</strong></td>
                <td>
                    <span class="badge {{ $p->tipo === 'empanada' ? 'badge-yellow' : 'badge-blue' }}">
                        {{ $p->tipo === 'empanada' ? '🥟 Empanada' : '🥔 Papa Rellena' }}
                    </span>
                </td>
                <td><strong>${{ number_format($p->precio, 0, ',', '.') }}</strong></td>
                <td>
                    <span class="badge {{ $p->activo ? 'badge-green' : 'badge-red' }}">
                        {{ $p->activo ? 'Activo' : 'Inactivo' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.productos.edit', $p) }}" class="btn btn-warning btn-sm">✏️ Editar</a>

                    @if(!$p->tieneVentas())
                    <form method="POST" action="{{ route('admin.productos.destroy', $p) }}" style="display:inline"
                          onsubmit="return confirm('¿Eliminar el producto «{{ $p->nombre }}»?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">🗑️ Eliminar</button>
                    </form>
                    @else
                    <span class="badge badge-red" title="Tiene ventas registradas" style="cursor:default;">🔒 Con ventas</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
