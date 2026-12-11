
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar producto - Papelería</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6fa;
        }

        .encabezado {
            background: #17365d;
            color: white;
            padding: 22px;
        }

        .formulario {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-top: 30px;
            margin-bottom: 30px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .btn-guardar {
            background: #198754;
            color: white;
        }

        .btn-guardar:hover {
            background: #146c43;
            color: white;
        }
    </style>
</head>

<body>

    <div class="encabezado">
        <h2>📚 Agregar producto</h2>
        <p class="mb-0">Registrar un nuevo artículo en el inventario</p>
    </div>

    <div class="container formulario">

        <h4 class="mb-4">Información del producto</h4>

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Revisa los siguientes datos:</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('productos.store') }}" method="POST">
            @csrf

            <div class="row">

                <!-- Nombre -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre del producto *</label>
                    <input type="text"
                           name="nombre"
                           class="form-control"
                           value="{{ old('nombre') }}"
                           required>
                </div>

                <!-- Código -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Código *</label>
                    <input type="text"
                           name="codigo"
                           class="form-control"
                           value="{{ old('codigo') }}"
                           required>
                </div>

                <!-- Descripción -->
                <div class="col-md-12 mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion"
                              class="form-control"
                              rows="2">{{ old('descripcion') }}</textarea>
                </div>

                <!-- Categorías -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Categoría *</label>

                    <select name="categoria_id" class="form-select" required>
                        <option value="">-- Selecciona una categoría --</option>

                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}"
                                {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- Proveedores -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Proveedor</label>

                    <select name="proveedor_id" class="form-select">
                        <option value="">-- Sin proveedor --</option>

                        @foreach($proveedores as $proveedor)
                            <option value="{{ $proveedor->id }}"
                                {{ old('proveedor_id') == $proveedor->id ? 'selected' : '' }}>
                                {{ $proveedor->nombre }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- Precio de compra -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Precio de compra *</label>
                    <input type="number"
                           name="precio_compra"
                           class="form-control"
                           step="0.01"
                           min="0"
                           value="{{ old('precio_compra') }}"
                           required>
                </div>

                <!-- Precio de venta -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Precio de venta *</label>
                    <input type="number"
                           name="precio_venta"
                           class="form-control"
                           step="0.01"
                           min="0"
                           value="{{ old('precio_venta') }}"
                           required>
                </div>

                <!-- Stock -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Cantidad en existencia *</label>
                    <input type="number"
                           name="stock"
                           class="form-control"
                           min="0"
                           value="{{ old('stock', 0) }}"
                           required>
                </div>

                <!-- Stock mínimo -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stock mínimo *</label>
                    <input type="number"
                           name="stock_minimo"
                           class="form-control"
                           min="0"
                           value="{{ old('stock_minimo', 5) }}"
                           required>
                </div>

            </div>

            <p class="text-muted small">
                * Los campos marcados son obligatorios.
            </p>

            <button type="submit" class="btn btn-guardar px-4">
                Guardar producto
            </button>

            <a href="{{ route('productos.index') }}"
               class="btn btn-secondary px-4">
                Cancelar
            </a>

        </form>

    </div>

</body>
</html>
