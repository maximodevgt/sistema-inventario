<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comercial Ayutla</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #dde5f1;
            margin: 0;
            padding: 0;
            color: #1f2937;
        }

        .navbar-custom {
            background: linear-gradient(90deg, #4f6fc7, #4258b8);
        }

        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: #ffffff !important;
            font-weight: 500;
        }

        .navbar-custom .nav-link:hover {
            color: #e6eeff !important;
        }

        .nav-link.active {
            background-color: rgba(255,255,255,0.16);
            border-radius: 8px;
            padding: 6px 12px !important;
        }

        .logo-navbar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ffffff;
        }

        .container-main {
            margin-top: 30px;
            margin-bottom: 30px;
            background-color: #e9eef5;
            padding: 26px;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(30, 41, 59, 0.08);
        }

        .card {
            border-radius: 14px;
            border: none;
            box-shadow: 0 4px 12px rgba(30, 41, 59, 0.06);
        }

        .btn {
            border-radius: 8px;
        }

        .table {
            background-color: #f7f9fc;
        }

        .table thead th {
            background-color: #232a34 !important;
            color: #ffffff !important;
        }

        .bg-success {
            background-color: #2a9a61 !important;
        }

        .bg-primary {
            background-color: #2c7be5 !important;
        }

        .bg-warning {
            background-color: #f4c542 !important;
            color: #1f2937 !important;
        }

        .bg-danger {
            background-color: #de425b !important;
        }

        .text-muted {
            color: #5f6b7a !important;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom shadow-sm">
        <div class="container-fluid px-4">

            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                Comercial Ayutla
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">
                            Inicio
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('productos.*') ? 'active' : '' }}"
                           href="{{ route('productos.index') }}">
                            Productos
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}"
                           href="{{ route('categorias.index') }}">
                            Categorías
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('ventas.index') || request()->routeIs('ventas.create') ? 'active' : '' }}"
                           href="{{ route('ventas.index') }}">
                            Ventas
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('ventas.cierre') || request()->routeIs('ventas.cierre.pdf') ? 'active' : '' }}"
                           href="{{ route('ventas.cierre') }}">
                            Cierre Diario
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('ventas.reporte') || request()->routeIs('ventas.reporte.pdf') ? 'active' : '' }}"
                           href="{{ route('ventas.reporte') }}">
                            Reporte por Fecha
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <img src="{{ asset('img/logo.jpeg') }}" alt="Logo" class="logo-navbar">
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <div class="container container-main">
        @yield('contenido')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>