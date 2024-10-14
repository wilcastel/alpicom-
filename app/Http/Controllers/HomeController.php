<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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

        return view('home', compact('data', 'columns'));
    }

    public function tablesArray()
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

        return view('partials.page1', compact('data', 'columns'));
    }
}
