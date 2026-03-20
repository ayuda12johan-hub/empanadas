<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Venta;
use App\Models\DetalleVenta;

class PosController extends Controller
{
    public function index()
    {
        $productos = Producto::where('activo', true)->orderBy('tipo')->orderBy('nombre')->get();
        return view('pos.index', compact('productos'));
    }

    public function buscarCliente(Request $request)
    {
        $query = $request->get('q', '');
        $clientes = collect();

        if (strlen($query) >= 2) {
            $clientes = Cliente::where('numero_documento', '!=', '0000000000')
                ->where(function ($q) use ($query) {
                    $q->where('nombre', 'like', "%{$query}%")
                      ->orWhere('numero_documento', 'like', "%{$query}%");
                })
                ->limit(10)
                ->get(['id', 'nombre', 'numero_documento', 'tipo_documento']);
        }

        return response()->json($clientes);
    }

    public function vender(Request $request)
    {
        $request->validate([
            'items'          => 'required|array|min:1',
            'items.*.id'     => 'required|exists:productos,id',
            'items.*.cant'   => 'required|integer|min:1',
            'cliente_id'     => 'nullable|exists:clientes,id',
        ]);

        $items = $request->input('items');
        $clienteId = $request->input('cliente_id') ?: null;

        // Calcular total
        $total = 0;
        $detallesData = [];

        foreach ($items as $item) {
            $producto = Producto::findOrFail($item['id']);
            $cantidad = (int) $item['cant'];
            $precioUnitario = $producto->precio;
            $subtotal = $precioUnitario * $cantidad;
            $total += $subtotal;

            $detallesData[] = [
                'producto_id'     => $producto->id,
                'cantidad'        => $cantidad,
                'precio_unitario' => $precioUnitario,
                'subtotal'        => $subtotal,
            ];
        }

        // Crear la venta
        $venta = Venta::create([
            'cliente_id'  => $clienteId,
            'total'       => $total,
            'fecha_venta' => now(),
        ]);

        // Crear los detalles
        foreach ($detallesData as $detalle) {
            $detalle['venta_id'] = $venta->id;
            DetalleVenta::create($detalle);
        }

        return redirect()->route('pos.index')
            ->with('success', "¡Venta #{$venta->id} registrada! Total: $" . number_format($total, 0, ',', '.'));
    }
}
