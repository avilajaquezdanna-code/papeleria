
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel | Papelería</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #173b65;
            color: white;
            position: fixed;
            padding: 25px 18px;
        }

        .sidebar h3 {
            font-size: 23px;
            margin-bottom: 35px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #28598b;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 20px 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
            height: 100%;
        }

        .stat-card h6 {
            color: #718096;
        }

        .stat-card h2 {
            font-weight: bold;
            margin-top: 12px;
            color: #173b65;
        }

        .green {
            border-left: 5px solid #20a66a;
        }

        .blue {
            border-left: 5px solid #3478c5;
        }

        .orange {
            border-left: 5px solid #ed9b35;
        }

        .section-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            margin-top: 25px;
        }

        .btn-add {
            background: #20a66a;
            color: white;
            border: none;
            padding: 10px 17px;
            border-radius: 8px;
        }

        .btn-add:hover {
            background: #168653;
            color: white;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <h3>📚 Mi Papelería</h3>

        <a href="/" class="active">🏠 Panel principal</a>
        <a href="#">📦 Productos</a>
        <a href="#">📂 Categorías</a>
        <a href="#">🚚 Proveedores</a>
        <a href="#">🔄 Movimientos</a>
        <a href="#">📊 Reportes</a>
        <a href="#">🤖 Chatbot</a>
        
</a>
    
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h4 class="mb-1">Panel principal</h4>
                <small class="text-muted">Sistema de inventario de papelería</small>
            </div>

            <span>👋 Bienvenido</span>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-xl-3">
                <div class="stat-card blue">
                    <h6>Total de productos</h6>
                    <h2>{{ $totalProductos }}</h2>
                    <small class="text-muted">Productos registrados</small>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card green">
                    <h6>Categorías</h6>
                    <h2>{{ $totalCategorias }}</h2>
                    <small class="text-muted">Categorías registradas</small>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card blue">
                    <h6>Proveedores</h6>
                    <h2>{{ $totalProveedores }}</h2>
                    <small class="text-muted">Proveedores registrados</small>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card orange">
                    <h6>Stock bajo</h6>
                    <h2>{{ $productosBajos }}</h2>
                    <small class="text-muted">Productos por revisar</small>
                </div>
            </div>

        </div>

        <div class="section-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Movimientos recientes</h5>
                <button class="btn-add" disabled>+ Nuevo movimiento</button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Tipo</th>
                            <th>Cantidad</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($ultimosMovimientos as $movimiento)
                            <tr>
                                <td>{{ $movimiento->producto->nombre ?? 'Producto eliminado' }}</td>

                                <td>
                                    @if($movimiento->tipo == 'entrada')
                                        <span class="badge bg-success">Entrada</span>
                                    @else
                                        <span class="badge bg-danger">Salida</span>
                                    @endif
                                </td>

                                <td>{{ $movimiento->cantidad }}</td>

                                <td>{{ $movimiento->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Todavía no hay movimientos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </main>

</body>
</html>
