<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorías - Papelería</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f6fa; }
        .encabezado { background: #17365d; color: white; padding: 22px; }
        .contenedor {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 30px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }
        .btn-agregar { background: #198754; color: white; }
        .btn-agregar:hover { background: #146c43; color: white; }
    </style>
</head>
<body>

<div class="encabezado">
    <h2>📂 Gestión de categorías</h2>
    <p class="mb-0">Organiza los productos de tu papelería</p>
</div>

<div class="container contenedor">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Lista de categorías</h4>
        <a href="{{ route('categorias.create') }}" class="btn btn-agregar">
            + Agregar categoría
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categorias as $categoria)
                    <tr>
                        <td>{{ $categoria->id }}</td>
                        <td>{{ $categoria->nombre }}</td>
                        <td>{{ $categoria->descripcion ?? 'Sin descripción' }}</td>
                        <td>
                            @if($categoria->estado)
                                <span class="badge bg-success">Activa</span>
                            @else
                                <span class="badge bg-secondary">Inactiva</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Todavía no hay categorías registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
        Volver al inicio
    </a>

</div>
</body>
</html>
