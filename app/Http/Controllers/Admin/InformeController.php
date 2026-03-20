<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\Cliente;
use Illuminate\Support\Facades\DB;

class InformeController extends Controller
{
    public function index(Request $request)
    {
        $desde = $request->get('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->get('hasta', now()->toDateString());

        // Total general en el periodo
        $totalPeriodo = Venta::whereBetween('fecha_venta', [$desde, $hasta . ' 23:59:59'])
            ->sum('total');

        $cantVentas = Venta::whereBetween('fecha_venta', [$desde, $hasta . ' 23:59:59'])
            ->count();

        // Ventas por dia
        $ventasPorDia = Venta::selectRaw('DATE(fecha_venta) as dia, COUNT(*) as cantidad, SUM(total) as total')
            ->whereBetween('fecha_venta', [$desde, $hasta . ' 23:59:59'])
            ->groupBy('dia')
            ->orderBy('dia')
            ->get();

        // Ventas por tipo de producto
        $ventasPorTipo = DB::table('detalle_ventas')
            ->join('ventas', 'ventas.id', '=', 'detalle_ventas.venta_id')
            ->join('productos', 'productos.id', '=', 'detalle_ventas.producto_id')
            ->whereBetween('ventas.fecha_venta', [$desde, $hasta . ' 23:59:59'])
            ->selectRaw('productos.tipo, SUM(detalle_ventas.cantidad) as total_unidades, SUM(detalle_ventas.subtotal) as total_ventas')
            ->groupBy('productos.tipo')
            ->get();

        // Top productos más vendidos
        $topProductos = DB::table('detalle_ventas')
            ->join('ventas', 'ventas.id', '=', 'detalle_ventas.venta_id')
            ->join('productos', 'productos.id', '=', 'detalle_ventas.producto_id')
            ->whereBetween('ventas.fecha_venta', [$desde, $hasta . ' 23:59:59'])
            ->selectRaw('productos.nombre, productos.tipo, SUM(detalle_ventas.cantidad) as unidades, SUM(detalle_ventas.subtotal) as ingresos')
            ->groupBy('productos.id', 'productos.nombre', 'productos.tipo')
            ->orderByDesc('unidades')
            ->limit(10)
            ->get();

        // Ventas mostrador vs clientes registrados
        $ventasMostrador = Venta::whereBetween('fecha_venta', [$desde, $hasta . ' 23:59:59'])
            ->whereNull('cliente_id')
            ->count();

        $ventasRegistrados = Venta::whereBetween('fecha_venta', [$desde, $hasta . ' 23:59:59'])
            ->whereNotNull('cliente_id')
            ->count();

        // Ventas por ciudad (clientes registrados)
        $ventasPorCiudad = DB::table('ventas')
            ->join('clientes', 'clientes.id', '=', 'ventas.cliente_id')
            ->whereBetween('ventas.fecha_venta', [$desde, $hasta . ' 23:59:59'])
            ->whereNotNull('ventas.cliente_id')
            ->selectRaw('clientes.ciudad, COUNT(*) as cantidad, SUM(ventas.total) as total')
            ->groupBy('clientes.ciudad')
            ->orderByDesc('total')
            ->get();

        return view('admin.informes.index', compact(
            'desde', 'hasta',
            'totalPeriodo', 'cantVentas',
            'ventasPorDia',
            'ventasPorTipo',
            'topProductos',
            'ventasMostrador', 'ventasRegistrados',
            'ventasPorCiudad'
        ));
    }
}
