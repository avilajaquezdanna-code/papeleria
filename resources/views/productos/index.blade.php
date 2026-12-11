<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Papelería</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6fa;
            font-family: Arial, sans-serif;
        }

        .encabezado {
            background: #17365d;
            color: white;
            padding: 22px;
        }

        .contenedor {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 30px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .btn-agregar {
            background: #198754;
            color: white;
        }

        .btn-agregar:hover {
            background: #146c43;
            color: white;
        }
    </style>
</head>
<body>

    <div class="encabezado">
        <h2>📚 Gestión de productos</h2>
        <p class="mb-0">Inventario de la papelería</p>
    </div>

    <div class="container contenedor">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Lista de productos</h4>

            <a href="{{ route('productos.create') }}"
               class="btn btn-agregar">
                + Agregar producto
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-primary">
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Proveedor</th>
                        <th>Precio venta</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($productos as $producto)
                        <tr>
                            <td>{{ $producto->codigo }}</td>
                            <td>{{ $producto->nombre }}</td>
                            <td>{{ $producto->categoria->nombre ?? 'Sin categoría' }}</td>
                            <td>{{ $producto->proveedor->nombre ?? 'Sin proveedor' }}</td>
                            <td>${{ number_format($producto->precio_venta, 2) }}</td>

                            <td>
                                @if($producto->stock <= $producto->stock_minimo)
                                    <span class="badge bg-danger">
                                        {{ $producto->stock }} - Bajo
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        {{ $producto->stock }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('productos.edit', $producto) }}"
                                   class="btn btn-sm btn-warning">
                                    Editar
                                </a>

                                <form action="{{ route('productos.destroy', $producto) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('¿Deseas eliminar este producto?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Todavía no hay productos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">
            Volver al inicio
        </a>

    </div>

</body>
</html>
