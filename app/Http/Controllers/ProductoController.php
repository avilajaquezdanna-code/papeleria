<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Proveedor;

class ProductoController extends Controller
{
    // Mostrar todos los productos
    public function index()
    {
        $productos = Producto::with(['categoria', 'proveedor'])
            ->latest()
            ->get();

        return view('productos.index', compact('productos'));
    }

    // Mostrar formulario para agregar
    
public function create()
{
    $categorias = Categoria::orderBy('nombre', 'asc')->get();
    $proveedores = Proveedor::orderBy('nombre', 'asc')->get();

    return view('productos.create', compact(
        'categorias',
        'proveedores'
    ));
}


    // Guardar producto
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'codigo' => 'required|string|max:255|unique:productos,codigo',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'proveedor_id' => 'nullable|exists:proveedores,id',
        ]);

        Producto::create($datos);

        return redirect()->route('productos.index')
            ->with('success', 'Producto agregado correctamente.');
    }

    // Mostrar formulario para editar
    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('estado', true)->get();
        $proveedores = Proveedor::where('estado', true)->get();

        return view('productos.edit', compact(
            'producto',
            'categorias',
            'proveedores'
        ));
    }

    // Actualizar producto
    public function update(Request $request, Producto $producto)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'codigo' => 'required|string|max:255|unique:productos,codigo,' . $producto->id,
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'proveedor_id' => 'nullable|exists:proveedores,id',
        ]);

        $producto->update($datos);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    // Eliminar producto
    public function destroy(Producto $producto)
    {
        if ($producto->movimientos()->exists()) {
            return redirect()->route('productos.index')
                ->with('error', 'No se puede eliminar porque tiene movimientos registrados.');
        }

        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
