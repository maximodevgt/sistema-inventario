@extends('layouts.app')

@section('contenido')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0" style="background-color:#f8fafc;">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">🧾 Ticket de Venta</h2>
                        <p class="mb-1"><strong>Venta No.:</strong> #{{ $venta->id }}</p>
                        <p class="mb-1"><strong>Cliente:</strong> {{ $venta->cliente ?: 'Consumidor Final' }}</p>
                        <p class="mb-1"><strong>Fecha:</strong> {{ $venta->created_at->timezone('America/Guatemala')->format('d/m/Y') }}</p>
                        <p class="mb-0"><strong>Hora:</strong> {{ $venta->created_at->timezone('America/Guatemala')->format('h:i A') }}</p>
                    </div>

                    <div class="text-end">
                        <img src="{{ asset('img/logo.jpeg') }}"
                             alt="Logo"
                             style="width: 85px; height: 85px; border-radius: 50%; object-fit: cover; border: 2px solid #3245b8;">
                    </div>
                </div>

                <div class="mb-4">
                    <h4 class="fw-bold mb-1">Comercial Ayutla</h4>
                    <p class="text-muted mb-0">Comprobante de venta</p>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-center">Precio</th>
                                <th class="text-center">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($venta->detalles as $detalle)
                                <tr>
                                    <td>{{ $detalle->producto->nombre ?? 'Producto eliminado' }}</td>
                                    <td class="text-center">{{ $detalle->cantidad }}</td>
                                    <td class="text-center">Q {{ number_format($detalle->precio_unitario, 2) }}</td>
                                    <td class="text-center fw-bold">Q {{ number_format($detalle->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">TOTAL</th>
                                <th class="text-center text-success fs-5">Q {{ number_format($venta->total, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('ventas.ticket.pdf', $venta->id) }}" class="btn btn-danger">
                        📄 Descargar PDF
                    </a>

                    <a href="{{ route('ventas.create') }}" class="btn btn-primary">
                        + Nueva venta
                    </a>

                    <a href="{{ route('ventas.index') }}" class="btn btn-secondary">
                        Ver historial
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection