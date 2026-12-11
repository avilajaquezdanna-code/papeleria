
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar categoría - Papelería</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f6fa; }
        .encabezado { background: #17365d; color: white; padding: 22px; }
        .formulario {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-top: 30px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }
        .btn-guardar { background: #198754; color: white; }
        .btn-guardar:hover { background: #146c43; color: white; }
    </style>
</head>
<body>

<div class="encabezado">
    <h2>📂 Agregar categoría</h2>
    <p class="mb-0">Registrar una nueva categoría</p>
</div>

<div class="container formulario">

    <h4 class="mb-4">Información de la categoría</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categorias.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre de la categoría *</label>
            <input type="text" name="nombre" class="form-control"
                   value="{{ old('nombre') }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion') }}</textarea>
        </div>

        <button type="submit" class="btn btn-guardar px-4">
            Guardar categoría
        </button>

        <a href="{{ route('categorias.index') }}" class="btn btn-secondary px-4">
            Cancelar
        </a>
    </form>

</div>
</body>
</html>
