<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Proveedor;
use App\Models\Movimiento;
class DashboardController extends Controller
{
    public function index()
    {
        $totalProductos = Producto::count();

        $totalCategorias = Categoria::count();

        $totalProveedores = Proveedor::count();

        $productosBajos = Producto::whereColumn(
            'stock',
            '<=',
            'stock_minimo'
        )->where('estado', true)->count();

        $ultimosMovimientos = Movimiento::with('producto')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProductos',
            'totalCategorias',
            'totalProveedores',
            'productosBajos',
            'ultimosMovimientos'
        ));
    }
}
