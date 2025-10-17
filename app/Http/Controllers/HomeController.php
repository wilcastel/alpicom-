<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class HomeController extends Controller
{
    public function index()
    {
        // Solo devolver la vista base - los datos se cargan via AJAX
        return view('home');
    }

    // Método anterior (comentado para referencia)
    /*
    public function index_old()
    {
        // Datos de ejemplo para la tabla
        $data = [
            [
                'id' => 1,
                'name' => 'Juan Pérez',
                'email' => 'juan@email.com',
                'age' => 25,
                'city' => 'Madrid',
                'status' => 'Activo'
            ],
            [
                'id' => 2,
                'name' => 'María García',
                'email' => 'maria@email.com',
                'age' => 30,
                'city' => 'Barcelona',
                'status' => 'Activo'
            ],
            [
                'id' => 3,
                'name' => 'Carlos López',
                'email' => 'carlos@email.com',
                'age' => 28,
                'city' => 'Valencia',
                'status' => 'Inactivo'
            ],
            [
                'id' => 4,
                'name' => 'Ana Martínez',
                'email' => 'ana@email.com',
                'age' => 35,
                'city' => 'Sevilla',
                'status' => 'Activo'
            ],
            [
                'id' => 5,
                'name' => 'Pedro Rodríguez',
                'email' => 'pedro@email.com',
                'age' => 22,
                'city' => 'Bilbao',
                'status' => 'Activo'
            ],
            [
                'id' => 6,
                'name' => 'Laura Sánchez',
                'email' => 'laura@email.com',
                'age' => 29,
                'city' => 'Málaga',
                'status' => 'Inactivo'
            ],
            [
                'id' => 7,
                'name' => 'Miguel Torres',
                'email' => 'miguel@email.com',
                'age' => 31,
                'city' => 'Zaragoza',
                'status' => 'Activo'
            ],
            [
                'id' => 8,
                'name' => 'Carmen Ruiz',
                'email' => 'carmen@email.com',
                'age' => 27,
                'city' => 'Murcia',
                'status' => 'Activo'
            ]
        ];

        // Configuración de columnas
        $columns = [
            [
                'key' => 'id',
                'label' => 'ID',
                'headerClass' => 'w-20'
            ],
            [
                'key' => 'name',
                'label' => 'Nombre',
                'headerClass' => 'w-1/4'
            ],
            [
                'key' => 'email',
                'label' => 'Email',
                'headerClass' => 'w-1/4'
            ],
            [
                'key' => 'age',
                'label' => 'Edad',
                'headerClass' => 'w-20'
            ],
            [
                'key' => 'city',
                'label' => 'Ciudad',
                'headerClass' => 'w-1/4'
            ],
            [
                'key' => 'status',
                'label' => 'Estado',
                'headerClass' => 'w-24',
                'cellClass' => 'text-center'
            ]
        ];

        // Datos de productos para Page 2 (Eloquent)
        $productos = Producto::orderBy('created_at', 'desc')->get();
        
        // Configuración de columnas para productos
        $productosColumns = [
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

        // Datos de la API de Rick and Morty para Page 3
        $rickMortyData = $this->getRickMortyData();
        $rickMortyColumns = [
            [
                'key' => 'id',
                'label' => 'ID',
                'sortable' => true,
                'width' => 'w-16'
            ],
            [
                'key' => 'name',
                'label' => 'Nombre',
                'sortable' => true,
                'searchable' => true,
                'cellClass' => 'font-semibold text-gray-900'
            ],
            [
                'key' => 'status',
                'label' => 'Estado',
                'sortable' => true,
                'cellClass' => 'text-center',
                'format' => 'rickMortyStatus'
            ],
            [
                'key' => 'species',
                'label' => 'Especie',
                'sortable' => true,
                'searchable' => true,
                'cellClass' => 'text-blue-600'
            ],
            [
                'key' => 'gender',
                'label' => 'Género',
                'sortable' => true,
                'cellClass' => 'text-purple-600'
            ],
            [
                'key' => 'origin.name',
                'label' => 'Origen',
                'sortable' => true,
                'searchable' => true,
                'cellClass' => 'text-gray-600'
            ],
            [
                'key' => 'location.name',
                'label' => 'Ubicación',
                'sortable' => true,
                'searchable' => true,
                'cellClass' => 'text-gray-600'
            ],
            [
                'key' => 'image',
                'label' => 'Imagen',
                'format' => 'image'
            ]
        ];

        // Datos con renderizadores para demostración
        $dataWithRenderers = [
            [
                'id' => 1,
                'name' => 'Juan Pérez',
                'email' => 'juan@email.com',
                'age' => 25,
                'city' => 'Madrid',
                'status' => 'Activo',
                'price' => 29.99,
                'priority' => 'Alta',
                'created_at' => '2025-10-16T10:30:00.000000Z'
            ],
            [
                'id' => 2,
                'name' => 'María García',
                'email' => 'maria@email.com',
                'age' => 30,
                'city' => 'Barcelona',
                'status' => 'Inactivo',
                'price' => 49.99,
                'priority' => 'Media',
                'created_at' => '2025-10-15T14:20:00.000000Z'
            ],
            [
                'id' => 3,
                'name' => 'Carlos López',
                'email' => 'carlos@email.com',
                'age' => 28,
                'city' => 'Valencia',
                'status' => 'Pendiente',
                'price' => 19.99,
                'priority' => 'Baja',
                'created_at' => '2025-10-14T09:15:00.000000Z'
            ],
            [
                'id' => 4,
                'name' => 'Ana Martínez',
                'email' => 'ana@email.com',
                'age' => 35,
                'city' => 'Sevilla',
                'status' => 'Activo',
                'price' => 79.99,
                'priority' => 'Alta',
                'created_at' => '2025-10-13T16:45:00.000000Z'
            ],
            [
                'id' => 5,
                'name' => 'Pedro Rodríguez',
                'email' => 'pedro@email.com',
                'age' => 22,
                'city' => 'Bilbao',
                'status' => 'Completada',
                'price' => 15.50,
                'priority' => 'Media',
                'created_at' => '2025-10-12T11:30:00.000000Z'
            ]
        ];

        // Columnas con renderizadores
        $columnsWithRenderers = [
            [
                'key' => 'id',
                'label' => 'ID',
                'headerClass' => 'w-16'
            ],
            [
                'key' => 'name',
                'label' => 'Nombre',
                'headerClass' => 'w-1/4'
            ],
            [
                'key' => 'email',
                'label' => 'Email',
                'headerClass' => 'w-1/4'
            ],
            [
                'key' => 'age',
                'label' => 'Edad',
                'headerClass' => 'w-20'
            ],
            [
                'key' => 'city',
                'label' => 'Ciudad',
                'headerClass' => 'w-1/4'
            ],
            [
                'key' => 'status',
                'label' => 'Estado',
                'headerClass' => 'w-24',
                'cellClass' => 'text-center',
                'render' => 'statusBadge'
            ],
            [
                'key' => 'price',
                'label' => 'Precio',
                'headerClass' => 'w-24',
                'cellClass' => 'text-right',
                'render' => 'currency'
            ],
            [
                'key' => 'priority',
                'label' => 'Prioridad',
                'headerClass' => 'w-24',
                'cellClass' => 'text-center',
                'render' => 'priorityBadge'
            ],
            [
                'key' => 'created_at',
                'label' => 'Creado',
                'headerClass' => 'w-32',
                'cellClass' => 'text-center',
                'render' => 'date'
            ],
            [
                'key' => 'actions',
                'label' => 'Acciones',
                'headerClass' => 'w-32',
                'cellClass' => 'text-center',
                'render' => 'actions'
            ]
        ];

        return view('home', compact('data', 'columns', 'productos', 'productosColumns', 'rickMortyData', 'rickMortyColumns', 'dataWithRenderers', 'columnsWithRenderers'));
    }
    */

    /**
     * Obtener datos de la API de Rick and Morty
     */
    private function getRickMortyData()
    {
        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->get('https://rickandmortyapi.com/api/character?page=1');
            $data = json_decode($response->getBody(), true);
            
            // Tomar solo los primeros 20 personajes para el ejemplo
            return array_slice($data['results'], 0, 20);
        } catch (\Exception $e) {
            // En caso de error, devolver datos de ejemplo
            return [
                [
                    'id' => 1,
                    'name' => 'Rick Sanchez',
                    'status' => 'Alive',
                    'species' => 'Human',
                    'gender' => 'Male',
                    'origin' => ['name' => 'Earth (C-137)'],
                    'location' => ['name' => 'Citadel of Ricks'],
                    'image' => 'https://rickandmortyapi.com/api/character/avatar/1.jpeg'
                ],
                [
                    'id' => 2,
                    'name' => 'Morty Smith',
                    'status' => 'Alive',
                    'species' => 'Human',
                    'gender' => 'Male',
                    'origin' => ['name' => 'Earth (C-137)'],
                    'location' => ['name' => 'Citadel of Ricks'],
                    'image' => 'https://rickandmortyapi.com/api/character/avatar/2.jpeg'
                ]
            ];
        }
    }

    // Métodos AJAX para cargar páginas individuales
    public function page1()
    {
        // Datos de ejemplo para la tabla
        $data = [
            [
                'id' => 1,
                'name' => 'Juan Pérez',
                'email' => 'juan@email.com',
                'age' => 25,
                'city' => 'Madrid',
                'status' => 'Activo'
            ],
            [
                'id' => 2,
                'name' => 'María García',
                'email' => 'maria@email.com',
                'age' => 30,
                'city' => 'Barcelona',
                'status' => 'Activo'
            ],
            [
                'id' => 3,
                'name' => 'Carlos López',
                'email' => 'carlos@email.com',
                'age' => 28,
                'city' => 'Valencia',
                'status' => 'Inactivo'
            ],
            [
                'id' => 4,
                'name' => 'Ana Martínez',
                'email' => 'ana@email.com',
                'age' => 35,
                'city' => 'Sevilla',
                'status' => 'Activo'
            ],
            [
                'id' => 5,
                'name' => 'Pedro Rodríguez',
                'email' => 'pedro@email.com',
                'age' => 22,
                'city' => 'Bilbao',
                'status' => 'Activo'
            ],
            [
                'id' => 6,
                'name' => 'Laura Sánchez',
                'email' => 'laura@email.com',
                'age' => 29,
                'city' => 'Málaga',
                'status' => 'Inactivo'
            ],
            [
                'id' => 7,
                'name' => 'Miguel Torres',
                'email' => 'miguel@email.com',
                'age' => 31,
                'city' => 'Zaragoza',
                'status' => 'Activo'
            ],
            [
                'id' => 8,
                'name' => 'Sofía Ruiz',
                'email' => 'sofia@email.com',
                'age' => 27,
                'city' => 'Murcia',
                'status' => 'Activo'
            ]
        ];

        // Configuración de columnas
        $columns = [
            [
                'key' => 'id',
                'label' => 'ID',
                'headerClass' => 'w-16',
                'cellClass' => 'text-center font-mono text-sm'
            ],
            [
                'key' => 'name',
                'label' => 'Nombre',
                'headerClass' => 'w-32',
                'cellClass' => 'font-medium'
            ],
            [
                'key' => 'email',
                'label' => 'Email',
                'headerClass' => 'w-48',
                'cellClass' => 'text-gray-600'
            ],
            [
                'key' => 'age',
                'label' => 'Edad',
                'headerClass' => 'w-20',
                'cellClass' => 'text-center'
            ],
            [
                'key' => 'city',
                'label' => 'Ciudad',
                'headerClass' => 'w-24',
                'cellClass' => 'text-center'
            ],
            [
                'key' => 'status',
                'label' => 'Estado',
                'headerClass' => 'w-24',
                'cellClass' => 'text-center'
            ]
        ];

        return view('partials.page1', compact('data', 'columns'));
    }

    public function page2()
    {
        // Intentar obtener productos de la base de datos, si no hay datos usar simulados
        try {
            $productos = Producto::all();
            if ($productos->isEmpty()) {
                // Si no hay productos en la BD, usar datos simulados
                $productos = collect([
                    (object)[
                        'id' => 1,
                        'nombre' => 'Laptop Dell XPS 13',
                        'categoria' => 'Computadoras',
                        'marca' => 'Dell',
                        'precio' => 1299.99,
                        'stock' => 15,
                        'estado' => 'activo',
                        'created_at' => now()
                    ],
                    (object)[
                        'id' => 2,
                        'nombre' => 'iPhone 15 Pro',
                        'categoria' => 'Smartphones',
                        'marca' => 'Apple',
                        'precio' => 999.99,
                        'stock' => 8,
                        'estado' => 'activo',
                        'created_at' => now()
                    ],
                    (object)[
                        'id' => 3,
                        'nombre' => 'Samsung Galaxy S24',
                        'categoria' => 'Smartphones',
                        'marca' => 'Samsung',
                        'precio' => 899.99,
                        'stock' => 0,
                        'estado' => 'agotado',
                        'created_at' => now()
                    ]
                ]);
            }
        } catch (\Exception $e) {
            // Si hay error con la BD, usar datos simulados
            $productos = collect([
                (object)[
                    'id' => 1,
                    'nombre' => 'Laptop Dell XPS 13',
                    'categoria' => 'Computadoras',
                    'marca' => 'Dell',
                    'precio' => 1299.99,
                    'stock' => 15,
                    'estado' => 'activo',
                    'created_at' => now()
                ],
                (object)[
                    'id' => 2,
                    'nombre' => 'iPhone 15 Pro',
                    'categoria' => 'Smartphones',
                    'marca' => 'Apple',
                    'precio' => 999.99,
                    'stock' => 8,
                    'estado' => 'activo',
                    'created_at' => now()
                ]
            ]);
        }
        $productosColumns = [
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

        return view('partials.page2', compact('productos', 'productosColumns'));
    }

    public function page3()
    {
        // Configuración de columnas para la tabla de Rick and Morty
        $columns = [
            [
                'key' => 'id',
                'label' => 'ID',
                'headerClass' => 'w-16',
                'cellClass' => 'text-center font-mono text-sm'
            ],
            [
                'key' => 'name',
                'label' => 'Nombre',
                'headerClass' => 'w-48',
                'cellClass' => 'font-medium'
            ],
            [
                'key' => 'status',
                'label' => 'Estado',
                'headerClass' => 'w-24',
                'cellClass' => 'text-center',
                'render' => 'statusBadge'
            ],
            [
                'key' => 'species',
                'label' => 'Especie',
                'headerClass' => 'w-32',
                'cellClass' => 'text-center'
            ],
            [
                'key' => 'gender',
                'label' => 'Género',
                'headerClass' => 'w-24',
                'cellClass' => 'text-center'
            ],
            [
                'key' => 'origin',
                'label' => 'Origen',
                'headerClass' => 'w-48',
                'cellClass' => 'text-gray-600',
                'render' => 'originName'
            ],
            [
                'key' => 'location',
                'label' => 'Ubicación',
                'headerClass' => 'w-48',
                'cellClass' => 'text-gray-600',
                'render' => 'locationName'
            ]
        ];

        return view('partials.page3', compact('columns'));
    }

    public function page4()
    {
        // Datos con renderizadores
        $dataWithRenderers = [
            [
                'id' => 1,
                'name' => 'Juan Pérez',
                'email' => 'juan@email.com',
                'status' => 'Activo',
                'price' => 29.99,
                'priority' => 'Alta',
                'created_at' => '2025-10-16'
            ],
            [
                'id' => 2,
                'name' => 'María García',
                'email' => 'maria@email.com',
                'status' => 'Inactivo',
                'price' => 49.99,
                'priority' => 'Media',
                'created_at' => '2025-10-15'
            ],
            [
                'id' => 3,
                'name' => 'Carlos López',
                'email' => 'carlos@email.com',
                'status' => 'Pendiente',
                'price' => 19.99,
                'priority' => 'Baja',
                'created_at' => '2025-10-14'
            ]
        ];

        // Columnas con renderizadores
        $columnsWithRenderers = [
            [
                'key' => 'id',
                'label' => 'ID',
                'headerClass' => 'w-16',
                'cellClass' => 'text-center font-mono text-sm'
            ],
            [
                'key' => 'name',
                'label' => 'Nombre',
                'headerClass' => 'w-32',
                'cellClass' => 'font-medium'
            ],
            [
                'key' => 'email',
                'label' => 'Email',
                'headerClass' => 'w-48',
                'cellClass' => 'text-gray-600'
            ],
            [
                'key' => 'status',
                'label' => 'Estado',
                'headerClass' => 'w-24',
                'cellClass' => 'text-center',
                'render' => 'statusBadge'
            ],
            [
                'key' => 'price',
                'label' => 'Precio',
                'headerClass' => 'w-24',
                'cellClass' => 'text-right',
                'render' => 'currency'
            ],
            [
                'key' => 'priority',
                'label' => 'Prioridad',
                'headerClass' => 'w-24',
                'cellClass' => 'text-center',
                'render' => 'priorityBadge'
            ],
            [
                'key' => 'created_at',
                'label' => 'Creado',
                'headerClass' => 'w-32',
                'cellClass' => 'text-center',
                'render' => 'date'
            ],
            [
                'key' => 'actions',
                'label' => 'Acciones',
                'headerClass' => 'w-32',
                'cellClass' => 'text-center',
                'render' => 'actions'
            ]
        ];

        return view('partials.page4', compact('dataWithRenderers', 'columnsWithRenderers'));
    }

    public function page5()
    {
        return view('partials.page5');
    }
}
