<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\Categoria;
use Carbon\Carbon;

class ProductoController extends Controller
{
    public function dashboard()
    {
        $hoy = Carbon::now('America/Guatemala');
        $inicioHoy = $hoy->copy()->startOfDay();
        $finHoy = $hoy->copy()->endOfDay();

        $ventasHoyColeccion = Venta::with('detalles.producto')
            ->whereBetween('created_at', [$inicioHoy, $finHoy])
            ->get();

        $totalVendidoHoy = $ventasHoyColeccion->sum('total');
        $ventasHoy = $ventasHoyColeccion->count();

        $stockBajo = Producto::where('stock', '>', 0)
            ->where('stock', '<=', 2)
            ->count();

        // Últimas ventas de HOY (no todas las ventas)
        $ultimasVentas = Venta::with('detalles.producto')
            ->whereBetween('created_at', [$inicioHoy, $finHoy])
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get()
            ->filter(function ($venta) {
                return $venta->detalles->count() > 0;
            });

        return view('dashboard', compact(
            'totalVendidoHoy',
            'ventasHoy',
            'stockBajo',
            'ultimasVentas',
            'hoy' // ← Enviamos la fecha
        ));
    }

    public function index(Request $request)
    {
        $query = Producto::query();

        if ($request->filled('categoria') && $request->categoria !== 'Todas') {
            $query->where('categoria', $request->categoria);
        }

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        $productos = $query->orderBy('id', 'desc')->get();

        $categorias = Categoria::orderBy('nombre', 'asc')
            ->pluck('nombre');

        return view('productos.index', compact('productos', 'categorias'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre', 'asc')
            ->pluck('nombre');

        return view('productos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'categoria' => 'required|string|max:100|exists:categorias,nombre',
            'nombre' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'color' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'descripcion' => 'nullable|string',
        ]);

        $estado = 'Activo';

        if ($request->stock == 0) {
            $estado = 'Agotado';
        } elseif ($request->stock <= 2) {
            $estado = 'Stock Bajo';
        }

        Producto::create([
            'categoria' => $request->categoria,
            'nombre' => $request->nombre,
            'modelo' => $request->modelo,
            'color' => $request->color,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'estado' => $estado,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('productos.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    public function edit($id)
    {
        $producto = Producto::findOrFail($id);

        $categorias = Categoria::orderBy('nombre', 'asc')
            ->pluck('nombre');

        return view('productos.edit', compact('producto', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $request->validate([
            'categoria' => 'required|string|max:100|exists:categorias,nombre',
            'nombre' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'color' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'descripcion' => 'nullable|string',
        ]);

        $estado = 'Activo';

        if ($request->stock == 0) {
            $estado = 'Agotado';
        } elseif ($request->stock <= 2) {
            $estado = 'Stock Bajo';
        }

        $producto->update([
            'categoria' => $request->categoria,
            'nombre' => $request->nombre,
            'modelo' => $request->modelo,
            'color' => $request->color,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'estado' => $estado,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}