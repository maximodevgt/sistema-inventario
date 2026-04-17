<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Venta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
        }
        .ticket {
            width: 300px;
            margin: 0 auto;
            text-align: center;
        }
        .logo {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #3245b8;
            margin-bottom: 6px;
        }
        .empresa {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .subtitulo {
            font-size: 13px;
            color: #444;
            margin-bottom: 10px;
        }
        .datos {
            text-align: left;
            margin-bottom: 10px;
            line-height: 1.6;
        }
        hr {
            border: none;
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        th, td {
            padding: 5px 3px;
            font-size: 11px;
        }
        th {
            border-bottom: 1px solid #000;
            text-align: left;
        }
        td {
            border-bottom: 1px dotted #999;
        }
        .right {
            text-align: right;
        }
        .center {
            text-align: center;
        }
        .producto-detalle {
            font-size: 10px;
            color: #666;
            margin-top: 2px;
        }
        .descuento {
            color: #999;
        }
        .precio-tachado {
            text-decoration: line-through;
            color: #aaa;
        }
        .total {
            margin-top: 10px;
            font-size: 16px;
            font-weight: bold;
            text-align: right;
        }
        .footer {
            margin-top: 14px;
            font-size: 11px;
            color: #333;
            line-height: 1.5;
        }
    </style>
</head>
<body>
<div class="ticket">
    <img src="{{ public_path('img/logo.jpeg') }}" class="logo" alt="Logo">
    <div class="empresa">Comercial Ayutla</div>
    <div class="subtitulo">Ticket de Venta</div>
    <hr>
    <div class="datos">
        <strong>Venta:</strong> #{{ $venta->id }}<br>
        <strong>Cliente:</strong> {{ $venta->cliente ?: 'Consumidor Final' }}<br>
        <strong>Fecha:</strong> {{ $venta->created_at->timezone('America/Guatemala')->format('d/m/Y') }}<br>
        <strong>Hora:</strong> {{ $venta->created_at->timezone('America/Guatemala')->format('h:i A') }}
    </div>
    <hr>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th class="center">Cant.</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($venta->detalles as $detalle)
                @php
                    $producto = $detalle->producto;
                    $nombreCompleto = $producto 
                        ? "{$producto->nombre} - {$producto->modelo} - {$producto->color}"
                        : 'Producto eliminado';
                    $precioOriginal = $producto ? (float)$producto->precio : 0;
                    $precioFinal = (float)$detalle->precio_unitario;
                    $tieneDescuento = $producto && $precioFinal < $precioOriginal;
                    $descuento = $tieneDescuento ? ($precioOriginal - $precioFinal) * $detalle->cantidad : 0;
                @endphp
                <tr>
                    <td>
                        <strong>{{ $nombreCompleto }}</strong>
                        @if($tieneDescuento)
                            <div class="producto-detalle">
                                <span class="precio-tachado">Precio: Q {{ number_format($precioOriginal, 2) }}</span><br>
                                <span class="descuento">Descuento: -Q {{ number_format($descuento, 2) }}</span>
                            </div>
                        @endif
                    </td>
                    <td class="center">{{ $detalle->cantidad }}</td>
                    <td class="right">Q {{ number_format($detalle->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        TOTAL: Q {{ number_format($venta->total, 2) }}
    </div>
    <hr>
    <div class="footer">
        Gracias por su compra<br>
        Comercial Ayutla
    </div>
</div>
</body>
</html>