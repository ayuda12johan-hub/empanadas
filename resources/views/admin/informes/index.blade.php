@extends('layouts.app')
@section('title', 'Informes de Ventas')

@section('extra-styles')
<style>
    .stats-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px; margin-bottom:24px; }
    .stat-card {
        background:#fff;
        border-radius:12px;
        padding:20px;
        text-align:center;
        box-shadow:0 1px 6px rgba(0,0,0,.08);
        border-top:4px solid #c0392b;
    }
    .stat-num  { font-size:2rem; font-weight:800; color:#c0392b; }
    .stat-label{ font-size:.85rem; color:#888; margin-top:4px; }

    .charts-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
    @media(max-width:760px){ .charts-grid { grid-template-columns:1fr; } }

    .filter-bar {
        background:#fff;
        border-radius:10px;
        padding:16px 20px;
        display:flex;
        align-items:flex-end;
        gap:14px;
        flex-wrap:wrap;
        margin-bottom:24px;
        box-shadow:0 1px 4px rgba(0,0,0,.07);
    }
    .filter-bar .form-group { margin-bottom:0; }
    .filter-bar label { font-size:.82rem; }
    .filter-bar input { padding:7px 10px; font-size:.88rem; }
</style>
@endsection

@section('content')
<h1 style="font-size:1.4rem; color:#922b21; font-weight:800; margin-bottom:20px;">📊 Informes de Ventas</h1>

{{-- Filtro de fechas --}}
<form method="GET" action="{{ route('admin.informes.index') }}">
    <div class="filter-bar">
        <div class="form-group">
            <label>Desde</label>
            <input type="date" name="desde" value="{{ $desde }}">
        </div>
        <div class="form-group">
            <label>Hasta</label>
            <input type="date" name="hasta" value="{{ $hasta }}">
        </div>
        <button type="submit" class="btn btn-primary">🔍 Filtrar</button>
        <a href="{{ route('admin.informes.index') }}" class="btn btn-secondary">↺ Este mes</a>
    </div>
</form>

{{-- Tarjetas resumen --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-num">{{ $cantVentas }}</div>
        <div class="stat-label">Ventas totales</div>
    </div>
    <div class="stat-card" style="border-top-color:#27ae60;">
        <div class="stat-num" style="color:#27ae60;">${{ number_format($totalPeriodo, 0, ',', '.') }}</div>
        <div class="stat-label">Ingresos totales</div>
    </div>
    <div class="stat-card" style="border-top-color:#2980b9;">
        <div class="stat-num" style="color:#2980b9;">{{ $ventasMostrador }}</div>
        <div class="stat-label">Ventas Mostrador</div>
    </div>
    <div class="stat-card" style="border-top-color:#8e44ad;">
        <div class="stat-num" style="color:#8e44ad;">{{ $ventasRegistrados }}</div>
        <div class="stat-label">Clientes Registrados</div>
    </div>
</div>

<div class="charts-grid">

    {{-- Gráfico ventas por día --}}
    <div class="card">
        <div class="card-title">📅 Ventas por Día</div>
        <canvas id="chartDias" height="220"></canvas>
    </div>

    {{-- Gráfico tipo cliente --}}
    <div class="card">
        <div class="card-title">👥 Tipo de Cliente</div>
        <canvas id="chartClientes" height="220"></canvas>
    </div>

    {{-- Gráfico ventas por tipo producto --}}
    <div class="card">
        <div class="card-title">🥟 Ventas por Tipo de Producto</div>
        <canvas id="chartTipo" height="220"></canvas>
    </div>

    {{-- Ventas por ciudad --}}
    <div class="card">
        <div class="card-title">🏙️ Ventas por Ciudad</div>
        @if($ventasPorCiudad->isEmpty())
            <p style="color:#bbb; text-align:center; padding:40px 0;">Sin datos de clientes con ciudad registrada.</p>
        @else
        <table>
            <thead>
                <tr><th>Ciudad</th><th>Ventas</th><th>Total</th></tr>
            </thead>
            <tbody>
                @foreach($ventasPorCiudad as $vc)
                <tr>
                    <td>{{ $vc->ciudad ?? 'Sin ciudad' }}</td>
                    <td>{{ $vc->cantidad }}</td>
                    <td><strong>${{ number_format($vc->total, 0, ',', '.') }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

</div>

{{-- Top productos --}}
<div class="card">
    <div class="card-title">🏆 Top Productos Más Vendidos</div>
    @if($topProductos->isEmpty())
        <p style="color:#bbb; text-align:center; padding:30px 0;">Sin ventas en el período.</p>
    @else
    <table>
        <thead>
            <tr><th>#</th><th>Producto</th><th>Tipo</th><th>Unidades</th><th>Ingresos</th></tr>
        </thead>
        <tbody>
            @foreach($topProductos as $i => $tp)
            <tr>
                <td><strong>{{ $i+1 }}</strong></td>
                <td>{{ $tp->nombre }}</td>
                <td>
                    <span class="badge {{ $tp->tipo === 'empanada' ? 'badge-yellow' : 'badge-blue' }}">
                        {{ $tp->tipo === 'empanada' ? '🥟 Empanada' : '🥔 Papa Rellena' }}
                    </span>
                </td>
                <td>{{ number_format($tp->unidades) }}</td>
                <td><strong>${{ number_format($tp->ingresos, 0, ',', '.') }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
// Datos desde PHP
const diasLabels  = @json($ventasPorDia->pluck('dia'));
const diasTotales = @json($ventasPorDia->pluck('total'));
const diasCants   = @json($ventasPorDia->pluck('cantidad'));

const tiposLabels = @json($ventasPorTipo->map(fn($t) => $t->tipo === 'empanada' ? 'Empanadas' : 'Papas Rellenas'));
const tiposUnid   = @json($ventasPorTipo->pluck('total_unidades'));

const mostrador    = {{ $ventasMostrador }};
const registrados  = {{ $ventasRegistrados }};

// Paleta
const rojo   = 'rgba(192,57,43,.8)';
const verde  = 'rgba(39,174,96,.8)';
const azul   = 'rgba(41,128,185,.8)';
const naranja= 'rgba(230,126,34,.8)';

// Chart ventas por día
new Chart(document.getElementById('chartDias'), {
    type: 'bar',
    data: {
        labels: diasLabels.length ? diasLabels : ['Sin datos'],
        datasets: [{
            label: 'Ingresos ($)',
            data: diasTotales,
            backgroundColor: rojo,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { ticks: { callback: v => '$' + v.toLocaleString('es-CO') } }
        }
    }
});

// Chart tipo de cliente
new Chart(document.getElementById('chartClientes'), {
    type: 'doughnut',
    data: {
        labels: ['Mostrador', 'Registrados'],
        datasets: [{ data: [mostrador, registrados], backgroundColor: [naranja, azul], borderWidth: 2 }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' },
            tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.raw} ventas` } }
        }
    }
});

// Chart tipo producto
new Chart(document.getElementById('chartTipo'), {
    type: 'pie',
    data: {
        labels: tiposLabels.length ? tiposLabels : ['Sin datos'],
        datasets: [{ data: tiposUnid, backgroundColor: [rojo, verde], borderWidth: 2 }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' },
            tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.raw} unidades` } }
        }
    }
});
</script>
@endsection
