<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas por Fecha</title>

    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { width: 100%; margin-bottom: 15px; }
        .header-table { width: 100%; border-collapse: collapse; }
        .header-table td { border: none; vertical-align: middle; }
        .logo {
            width: 90px; height: 90px; border-radius: 50%;
            object-fit: cover; border: 3px solid #1e3c72;
        }
        .empresa { font-size: 20px; font-weight: bold; }
        .titulo { font-size: 14px; color: #555; }
        .fecha { margin-top: 5px; }
        hr { margin-top: 10px; margin-bottom: 10px; border: 1px solid #000; }
        .resumen { margin-top: 10px; margin-bottom: 15px; }
        .resumen p { margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background: #ddd; }
    </style>
</head>
<body>

<div class="header">
    <table class="header-table">
        <tr>
            <td>
                <div class="empresa">Comercial Ayutla</div>
                <div class="titulo">Reporte de Ventas por Fecha</div>
                <div class="fecha">
                    <strong>Fecha:</strong> {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}
                </div>
            </td>

            <td style="text-align: right;">
                <img src="{{ public_path('img/logo.jpeg') }}" class="logo">
            </td>
        </tr>
    </table>
</div>

<hr>

<div class="resumen">
    <p><strong>Total vendido:</strong> Q {{ number_format($totalVentas, 2) }}</p>
    <p><strong>Número de ventas:</strong> {{ $numeroVentas }}</p>
    <p><strong>Productos vendidos:</strong> {{ $cantidadProductos }}</p>
</div>

<table>
    <thead>
        <tr>
            <th>Venta</th>
            <th>Productos</th>
            <th>Cantidad total</th>
            <th>Total</th>
            <th>Hora</th>
        </tr>
    </thead>
    <tbody>
        @forelse($ventas as $venta)
            <tr>
                <td>#{{ $venta->id }}</td>
                <td>
                    @foreach($venta->detalles as $detalle)
                        <div>
                            {{ $detalle->producto->nombre ?? 'Producto eliminado' }}
                            — {{ $detalle->cantidad }} x Q {{ number_format($detalle->precio_unitario, 2) }}
                        </div>
                    @endforeach
                </td>
                <td>{{ $venta->detalles->sum('cantidad') }}</td>
                <td>Q {{ number_format($venta->total, 2) }}</td>
                <td>{{ $venta->created_at->timezone('America/Guatemala')->format('h:i A') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No hay ventas para esta fecha</td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>