<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Mostrar la vista de productos con data-table
     */
    public function index()
    {
        // Obtener todos los productos con paginación
        $productos = Producto::orderBy('created_at', 'desc')->get();
        
        // Configurar las columnas para el data-table
        $columns = [
            [
                'key' => 'id',
                'label' => 'ID',
                'sortable' => true,
                'width' => 'w-16'
            ],
            [
                'key' => 'nombre',
                'label' => 'Producto',
                'sortable' => true,
                'searchable' => true,
                'cellClass' => 'font-semibold text-gray-900'
            ],
            [
                'key' => 'categoria',
                'label' => 'Categoría',
                'sortable' => true,
                'searchable' => true,
                'cellClass' => 'text-blue-600'
            ],
            [
                'key' => 'marca',
                'label' => 'Marca',
                'sortable' => true,
                'searchable' => true,
                'cellClass' => 'text-gray-600'
            ],
            [
                'key' => 'precio',
                'label' => 'Precio',
                'sortable' => true,
                'cellClass' => 'font-bold text-green-600',
                'format' => 'currency'
            ],
            [
                'key' => 'stock',
                'label' => 'Stock',
                'sortable' => true,
                'cellClass' => 'text-center',
                'format' => 'stock'
            ],
            [
                'key' => 'estado',
                'label' => 'Estado',
                'sortable' => true,
                'cellClass' => 'text-center',
                'format' => 'status'
            ],
            [
                'key' => 'created_at',
                'label' => 'Creado',
                'sortable' => true,
                'format' => 'date'
            ]
        ];

        return view('productos.index', compact('productos', 'columns'));
    }

    /**
     * API endpoint para obtener productos (para AJAX)
     */
    public function api()
    {
        $productos = Producto::orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'data' => $productos,
            'total' => $productos->count()
        ]);
    }
}
