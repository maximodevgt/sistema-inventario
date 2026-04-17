<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\DetalleVenta;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function create()
    {
        $productos = Producto::where('stock', '>', 0)
            ->orderBy('nombre', 'asc')
            ->get();

        return view('ventas.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente' => 'nullable|string|max:150',
            'productos' => 'required|array|min:1',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio_unitario' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $totalGeneral = 0;
            $detalles = [];

            foreach ($request->productos as $item) {
                // lockForUpdate: evita que dos cajeros vendan el mismo stock
                // al mismo tiempo (importante en PostgreSQL por MVCC).
                $producto = Producto::where('id', $item['producto_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $cantidad = (int) $item['cantidad'];
                $precioOriginal = (float) $producto->precio;
                $precioFinal = (float) $item['precio_unitario'];

                if ($cantidad > $producto->stock) {
                    throw new \Exception('Stock insuficiente para el producto: ' . $producto->nombre);
                }

                // Seguridad: el precio final nunca puede ser mayor al original.
                // Evita que un cajero suba precios y se quede con la diferencia.
                if ($precioFinal > $precioOriginal) {
                    throw new \Exception(
                        'El precio de "' . $producto->nombre .
                        '" no puede ser mayor a Q ' . number_format($precioOriginal, 2)
                    );
                }

                if ($precioFinal < 0) {
                    throw new \Exception('El precio no puede ser negativo.');
                }

                $subtotal = $precioFinal * $cantidad;
                $totalGeneral += $subtotal;

                $detalles[] = [
                    'producto' => $producto,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioFinal,
                    'subtotal' => $subtotal,
                ];
            }

            $cliente = trim($request->cliente ?? '') !== ''
                ? trim($request->cliente)
                : 'Consumidor Final';

            $venta = Venta::create([
                'cliente' => $cliente,
                'total' => $totalGeneral,
            ]);

            foreach ($detalles as $item) {
                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $item['producto']->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'subtotal' => $item['subtotal'],
                ]);

                $nuevoStock = $item['producto']->stock - $item['cantidad'];

                if ($nuevoStock == 0) {
                    $estado = 'Agotado';
                } elseif ($nuevoStock <= 2) {
                    $estado = 'Stock Bajo';
                } else {
                    $estado = 'Activo';
                }

                $item['producto']->update([
                    'stock' => $nuevoStock,
                    'estado' => $estado,
                ]);
            }

            DB::commit();

            return redirect()->route('ventas.ticket', $venta->id)
                ->with('success', 'Venta registrada correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function ticket($id)
    {
        $venta = Venta::with('detalles.producto')->findOrFail($id);

        return view('ventas.ticket', compact('venta'));
    }

    public function ticketPDF($id)
    {
        $venta = Venta::with('detalles.producto')->findOrFail($id);

        $pdf = Pdf::loadView('ventas.ticket_pdf', compact('venta'));

        return $pdf->download('ticket_venta_' . $venta->id . '.pdf');
    }

    public function index(Request $request)
    {
        $query = Venta::with('detalles.producto');

        if ($request->filled('inicio') || $request->filled('fin')) {
            if ($request->filled('inicio')) {
                $inicio = Carbon::parse($request->inicio, 'America/Guatemala')->startOfDay();
                $query->where('created_at', '>=', $inicio);
            }

            if ($request->filled('fin')) {
                $fin = Carbon::parse($request->fin, 'America/Guatemala')->endOfDay();
                $query->where('created_at', '<=', $fin);
            }
        } else {
            $inicioHoy = Carbon::now('America/Guatemala')->startOfDay();
            $finHoy = Carbon::now('America/Guatemala')->endOfDay();
            $query->whereBetween('created_at', [$inicioHoy, $finHoy]);
        }

        $ventas = $query->orderBy('created_at', 'desc')->get();

        return view('ventas.index', compact('ventas'));
    }

    public function cierre()
    {
        $inicioHoy = Carbon::now('America/Guatemala')->startOfDay();
        $finHoy = Carbon::now('America/Guatemala')->endOfDay();

        $ventas = Venta::with('detalles.producto')
            ->whereBetween('created_at', [$inicioHoy, $finHoy])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalVentas = $ventas->sum('total');
        $cantidadProductos = $ventas->sum(function ($venta) {
            return $venta->detalles->sum('cantidad');
        });
        $numeroVentas = $ventas->count();

        return view('ventas.cierre', compact(
            'ventas',
            'totalVentas',
            'cantidadProductos',
            'numeroVentas'
        ));
    }

    public function cierrePDF()
    {
        $fecha = Carbon::now('America/Guatemala')->toDateString();
        $inicioHoy = Carbon::now('America/Guatemala')->startOfDay();
        $finHoy = Carbon::now('America/Guatemala')->endOfDay();

        $ventas = Venta::with('detalles.producto')
            ->whereBetween('created_at', [$inicioHoy, $finHoy])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalVentas = $ventas->sum('total');
        $cantidadProductos = $ventas->sum(function ($venta) {
            return $venta->detalles->sum('cantidad');
        });
        $numeroVentas = $ventas->count();

        $pdf = Pdf::loadView('ventas.cierre_pdf', compact(
            'ventas',
            'fecha',
            'totalVentas',
            'cantidadProductos',
            'numeroVentas'
        ));

        return $pdf->download('cierre_diario_' . $fecha . '.pdf');
    }

    public function reporte(Request $request)
    {
        $fecha = $request->input('fecha', Carbon::now('America/Guatemala')->toDateString());

        $inicio = Carbon::parse($fecha, 'America/Guatemala')->startOfDay();
        $fin = Carbon::parse($fecha, 'America/Guatemala')->endOfDay();

        $ventas = Venta::with('detalles.producto')
            ->whereBetween('created_at', [$inicio, $fin])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalVentas = $ventas->sum('total');
        $cantidadProductos = $ventas->sum(function ($venta) {
            return $venta->detalles->sum('cantidad');
        });
        $numeroVentas = $ventas->count();

        return view('ventas.reporte', compact(
            'ventas',
            'fecha',
            'totalVentas',
            'cantidadProductos',
            'numeroVentas'
        ));
    }

    public function reportePDF(Request $request)
    {
        $fecha = $request->input('fecha', Carbon::now('America/Guatemala')->toDateString());

        $inicio = Carbon::parse($fecha, 'America/Guatemala')->startOfDay();
        $fin = Carbon::parse($fecha, 'America/Guatemala')->endOfDay();

        $ventas = Venta::with('detalles.producto')
            ->whereBetween('created_at', [$inicio, $fin])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalVentas = $ventas->sum('total');
        $cantidadProductos = $ventas->sum(function ($venta) {
            return $venta->detalles->sum('cantidad');
        });
        $numeroVentas = $ventas->count();

        $pdf = Pdf::loadView('ventas.pdf', compact(
            'ventas',
            'fecha',
            'totalVentas',
            'cantidadProductos',
            'numeroVentas'
        ));

        return $pdf->download('reporte_ventas_' . $fecha . '.pdf');
    }
}