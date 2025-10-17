<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class HomeController extends Controller
{
    public function index()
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
}
