@extends('layouts.app')
@section('title', 'Editar Cliente')

@section('content')
<div style="max-width:560px; margin:0 auto;">
    <h1 style="font-size:1.3rem; color:#922b21; font-weight:800; margin-bottom:20px;">✏️ Editar Cliente</h1>

    <div class="card">
        <form method="POST" action="{{ route('admin.clientes.update', $cliente) }}">
            @csrf @method('PUT')

            <div style="display:grid; grid-template-columns:160px 1fr; gap:12px;">
                <div class="form-group">
                    <label>Tipo Doc. *</label>
                    <select name="tipo_documento" required>
                        @foreach(['CC','NIT','Pasaporte','CE'] as $tipo)
                            <option value="{{ $tipo }}" {{ old('tipo_documento', $cliente->tipo_documento) === $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Número de Documento *</label>
                    <input type="text" name="numero_documento" value="{{ old('numero_documento', $cliente->numero_documento) }}" required>
                    @error('numero_documento')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label>Nombre completo *</label>
                <input type="text" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" required>
            </div>

            <div class="form-group">
                <label>Dirección</label>
                <input type="text" name="direccion" value="{{ old('direccion', $cliente->direccion) }}">
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <div class="form-group">
                    <label>Ciudad</label>
                    <input type="text" name="ciudad" value="{{ old('ciudad', $cliente->ciudad) }}">
                </div>
                <div class="form-group">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}">
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-top:8px;">
                <button type="submit" class="btn btn-primary">💾 Actualizar</button>
                <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary">← Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
