@extends('layouts.app')
@section('title', 'Nuevo Producto')

@section('content')
<div style="max-width:520px; margin:0 auto;">
    <h1 style="font-size:1.3rem; color:#922b21; font-weight:800; margin-bottom:20px;">📦 Nuevo Producto</h1>

    <div class="card">
        <form method="POST" action="{{ route('admin.productos.store') }}">
            @csrf

            <div class="form-group">
                <label>Nombre del producto *</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" placeholder="Ej: Empanada de Pollo" required>
                @error('nombre')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Tipo *</label>
                <select name="tipo" required>
                    <option value="">-- Seleccionar --</option>
                    <option value="empanada"    {{ old('tipo') === 'empanada'    ? 'selected' : '' }}>🥟 Empanada</option>
                    <option value="papa_rellena"{{ old('tipo') === 'papa_rellena'? 'selected' : '' }}>🥔 Papa Rellena</option>
                </select>
                @error('tipo')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Precio (COP) *</label>
                <input type="number" name="precio" value="{{ old('precio') }}" min="0" step="50" placeholder="Ej: 2500" required>
                @error('precio')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="activo" {{ old('activo', '1') ? 'checked' : '' }} style="width:auto;">
                    Producto activo (disponible en el POS)
                </label>
            </div>

            <div style="display:flex; gap:10px; margin-top:8px;">
                <button type="submit" class="btn btn-primary">💾 Guardar Producto</button>
                <a href="{{ route('admin.productos.index') }}" class="btn btn-secondary">← Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
