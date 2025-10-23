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
    public function page1(Request $request)
    {
        // Solo mostrar respuesta AJAX si tiene parámetros específicos de AJAX avanzado
        if ($request->hasAny(['usuario_id', 'filtro', 'tema'])) {
            $resultado = [
                'metodo' => 'GET',
                'datos_recibidos' => $request->all(),
                'timestamp' => now()->format('Y-m-d H:i:s'),
                'csrf_token' => $request->has('_token') ? 'Token CSRF válido' : 'Sin token CSRF',
                'mensaje' => 'Parámetros GET procesados correctamente'
            ];
            return view('partials.ajax-response', compact('resultado'));
        }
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

    public function page6()
    {
        return view('partials.page6');
    }

    public function page7()
    {
        return view('partials.page7');
    }

    // Métodos POST para AJAX avanzado
    public function page1Post(Request $request)
    {
        // Obtener todos los datos enviados
        $datos = $request->all();
        
        // Simular procesamiento
        $resultado = [
            'metodo' => 'POST',
            'datos_recibidos' => $datos,
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'csrf_token' => $request->has('_token') ? 'Token CSRF válido' : 'Sin token CSRF',
            'mensaje' => 'Datos procesados correctamente via POST'
        ];

        return view('partials.ajax-response', compact('resultado'));
    }

    public function page2Post(Request $request)
    {
        return $this->page1Post($request);
    }

    public function page3Post(Request $request)
    {
        return $this->page1Post($request);
    }

    public function page4Post(Request $request)
    {
        return $this->page1Post($request);
    }

    public function page5Post(Request $request)
    {
        return $this->page1Post($request);
    }

    public function page6Post(Request $request)
    {
        return $this->page1Post($request);
    }

    public function page7Post(Request $request)
    {
        return $this->page1Post($request);
    }

    // Página completa de AJAX Avanzado (independiente)
    public function ajaxAvanzado()
    {
        return view('ajax-avanzado');
    }

    // Página 8 - Formularios AJAX dentro de navegación AJAX
    public function page8()
    {
        return view('partials.page8');
    }

    public function page8Post(Request $request)
    {
        $datos = $request->all();
        $resultado = [
            'metodo' => 'POST',
            'datos_recibidos' => $datos,
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'csrf_token' => $request->has('_token') ? 'Token CSRF válido' : 'Sin token CSRF',
            'mensaje' => 'Datos procesados correctamente via POST desde página 8'
        ];
        return view('partials.ajax-response', compact('resultado'));
    }

    // Métodos para formularios AJAX anidados
    public function formularioGet(Request $request)
    {
        $resultado = [
            'metodo' => 'GET',
            'datos_recibidos' => $request->all(),
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'mensaje' => 'Formulario GET procesado correctamente'
        ];
        return view('partials.ajax-response', compact('resultado'));
    }

    public function formularioPost(Request $request)
    {
        $datos = $request->all();
        $resultado = [
            'metodo' => 'POST',
            'datos_recibidos' => $datos,
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'csrf_token' => $request->has('_token') ? 'Token CSRF válido' : 'Sin token CSRF',
            'mensaje' => 'Formulario POST procesado correctamente'
        ];
        return view('partials.ajax-response', compact('resultado'));
    }

    public function formularioInteractivo(Request $request)
    {
        $datos = $request->all();
        $resultado = [
            'metodo' => 'POST',
            'datos_recibidos' => $datos,
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'csrf_token' => $request->has('_token') ? 'Token CSRF válido' : 'Sin token CSRF',
            'mensaje' => 'Formulario interactivo procesado correctamente'
        ];
        return view('partials.ajax-response', compact('resultado'));
    }

    public function page9()
    {
        // Datos de ejemplo para el acordeón (similar a DataTables)
        $faqData = [
            [
                'id' => 'faq-1',
                'title' => '¿Qué características están incluidas?',
                'content' => 'En nuestro template, encontrarás una variedad de características que mejoran la funcionalidad de tu sitio web. Estas incluyen un diseño responsivo para asegurar compatibilidad en todos los dispositivos, widgets personalizables para adaptar tu sitio a tus preferencias, y optimización SEO para aumentar tu visibilidad en línea.',
                'icon' => '<svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'faq-2',
                'title' => '¿Puedo usar PayPal para pagarte?',
                'content' => '¡Por supuesto! Ofrecemos PayPal como una opción de pago segura y conveniente para tus transacciones. Puedes usarlo para realizar pagos con facilidad.',
                'icon' => '<svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'faq-3',
                'title' => '¿Tengo acceso a la comunidad?',
                'content' => 'Al comprar nuestro template, obtendrás acceso a nuestra próspera comunidad. Aquí, puedes participar en discusiones, buscar consejos y recibir apoyo de otros usuarios y nuestro equipo.',
                'icon' => '<svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'faq-4',
                'title' => '¿Puedo obtener un reembolso por si acaso?',
                'content' => 'Tu satisfacción es nuestra prioridad. Proporcionamos una garantía de devolución de dinero de 7 días, dándote tranquilidad. Si el template no cumple con tus expectativas, puedes solicitar un reembolso dentro de este período.',
                'icon' => '<svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'faq-5',
                'title' => '¿Ofrecen soporte por email?',
                'content' => 'Estamos comprometidos a asistirte. Ofrecemos soporte por email para abordar cualquier pregunta o problema que puedas encontrar mientras usas nuestro template. Contáctanos, y estaremos felices de ayudar.',
                'icon' => '<svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'faq-6',
                'title' => '¿Las actualizaciones son gratuitas de por vida?',
                'content' => 'Como cliente valorado, disfrutarás de actualizaciones gratuitas para el template. Estas actualizaciones continuarán estando disponibles para ti mientras sigas siendo cliente, asegurando que tu template se mantenga actual y relevante.',
                'icon' => '<svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>',
                'iconPosition' => 'left'
            ]
        ];

        // Datos de características del producto
        $featuresData = [
            [
                'id' => 'feature-1',
                'title' => 'Diseño Responsivo',
                'content' => 'Nuestro template se adapta perfectamente a todos los dispositivos: móviles, tablets y escritorio. Garantizamos una experiencia de usuario óptima en cualquier pantalla.',
                'icon' => '<svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'feature-2',
                'title' => 'Optimización SEO',
                'content' => 'Incluye todas las mejores prácticas de SEO para mejorar tu posicionamiento en los motores de búsqueda. Meta tags, estructura semántica y velocidad optimizada.',
                'icon' => '<svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'feature-3',
                'title' => 'Componentes Reutilizables',
                'content' => 'Más de 50 componentes listos para usar: botones, formularios, tablas, modales, acordeones y más. Todo con documentación completa y ejemplos.',
                'icon' => '<svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>',
                'iconPosition' => 'left'
            ]
        ];

        // Configuración para diferentes acordeones
        $accordionConfigs = [
            'faq' => [
                'allowMultiple' => false,
                'defaultOpen' => 'faq-1',
                'variant' => 'default',
                'size' => 'md',
                'colorScheme' => 'blue'
            ],
            'features' => [
                'allowMultiple' => true,
                'defaultOpen' => null,
                'variant' => 'card',
                'size' => 'lg',
                'colorScheme' => 'purple'
            ],
            'support' => [
                'allowMultiple' => false,
                'defaultOpen' => 'support-1',
                'variant' => 'bordered',
                'size' => 'md',
                'colorScheme' => 'green'
            ],
            'pricing' => [
                'allowMultiple' => true,
                'defaultOpen' => null,
                'variant' => 'minimal',
                'size' => 'sm',
                'colorScheme' => 'red'
            ]
        ];

        // Datos adicionales para ejemplos de colores
        $supportData = [
            [
                'id' => 'support-1',
                'title' => '¿Cómo contactar soporte?',
                'content' => 'Puedes contactar nuestro equipo de soporte a través de email, chat en vivo o teléfono. Estamos disponibles 24/7 para ayudarte.',
                'icon' => '<svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M12 2.25a9.75 9.75 0 100 19.5 9.75 9.75 0 000-19.5z"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'support-2',
                'title' => '¿Cuál es el tiempo de respuesta?',
                'content' => 'Nuestro tiempo de respuesta promedio es de 2 horas para consultas generales y 30 minutos para problemas críticos.',
                'icon' => '<svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                'iconPosition' => 'left'
            ]
        ];

        $pricingData = [
            [
                'id' => 'pricing-1',
                'title' => 'Plan Básico - $29/mes',
                'content' => 'Incluye todas las características básicas, soporte por email y actualizaciones mensuales.',
                'icon' => '<svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'pricing-2',
                'title' => 'Plan Pro - $59/mes',
                'content' => 'Incluye características avanzadas, soporte prioritario, actualizaciones semanales y acceso a la comunidad premium.',
                'icon' => '<svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'pricing-3',
                'title' => 'Plan Enterprise - $99/mes',
                'content' => 'Incluye todas las características, soporte 24/7, actualizaciones diarias, integración personalizada y consultoría.',
                'icon' => '<svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>',
                'iconPosition' => 'left'
            ]
        ];

        // Datos para ejemplos con colores directos
        $customColorData = [
            [
                'id' => 'custom-1',
                'title' => 'Color Personalizado - Emerald',
                'content' => 'Este acordeón usa el color emerald-500 directamente como color principal.',
                'icon' => '<svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'custom-2',
                'title' => 'Color Personalizado - Orange',
                'content' => 'Este acordeón usa el color orange-600 directamente como color principal.',
                'icon' => '<svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>',
                'iconPosition' => 'left'
            ]
        ];

        $darkModeData = [
            [
                'id' => 'dark-1',
                'title' => 'Modo Oscuro - Característica 1',
                'content' => 'Este acordeón está configurado para modo oscuro con colores adaptados automáticamente.',
                'icon' => '<svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'dark-2',
                'title' => 'Modo Oscuro - Característica 2',
                'content' => 'Los colores se adaptan automáticamente para mantener buena legibilidad en modo oscuro.',
                'icon' => '<svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>',
                'iconPosition' => 'left'
            ]
        ];

        // Datos para ejemplos con bordes redondeados
        $roundedData = [
            [
                'id' => 'rounded-1',
                'title' => 'Bordes Redondeados - Característica 1',
                'content' => 'Este acordeón tiene bordes redondeados en la parte superior para un diseño más suave.',
                'icon' => '<svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'rounded-2',
                'title' => 'Bordes Redondeados - Característica 2',
                'content' => 'Los bordes redondeados dan un aspecto más moderno y amigable al componente.',
                'icon' => '<svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                'iconPosition' => 'left'
            ]
        ];

        // Datos para ejemplos con colores de texto personalizados
        $customTextColorData = [
            [
                'id' => 'text-1',
                'title' => 'Texto Personalizado - Característica 1',
                'content' => 'Este acordeón tiene colores de texto personalizados en el header.',
                'icon' => '<svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zM21 5a2 2 0 00-2-2h-4a2 2 0 00-2 2v12a4 4 0 004 4h4a2 2 0 002-2V5z"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'text-2',
                'title' => 'Texto Personalizado - Característica 2',
                'content' => 'Puedes personalizar tanto el color del título como del subtítulo del header.',
                'icon' => '<svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>',
                'iconPosition' => 'left'
            ]
        ];

        // Datos en formato JSON para uso universal
        $jsonExamples = [
            'faq' => [
                'data' => json_encode($faqData),
                'config' => json_encode(array_merge($accordionConfigs['faq'], [
                    'title' => 'FAQ con JSON',
                    'subtitle' => 'Preguntas frecuentes usando datos JSON'
                ]))
            ],
            'features' => [
                'data' => json_encode($featuresData),
                'config' => json_encode(array_merge($accordionConfigs['features'], [
                    'title' => 'Características con JSON',
                    'subtitle' => 'Funcionalidades usando datos JSON'
                ]))
            ],
            'support' => [
                'data' => json_encode($supportData),
                'config' => json_encode(array_merge($accordionConfigs['support'], [
                    'title' => 'Soporte con JSON',
                    'subtitle' => 'Información de soporte usando datos JSON'
                ]))
            ],
            'pricing' => [
                'data' => json_encode($pricingData),
                'config' => json_encode(array_merge($accordionConfigs['pricing'], [
                    'title' => 'Precios con JSON',
                    'subtitle' => 'Planes de precios usando datos JSON'
                ]))
            ],
            'custom' => [
                'data' => json_encode($customColorData),
                'config' => json_encode([
                    'allowMultiple' => true,
                    'variant' => 'bordered',
                    'size' => 'md',
                    'primaryColor' => 'emerald-500',
                    'roundedTop' => true,
                    'title' => 'Colores Personalizados',
                    'subtitle' => 'Usando datos JSON'
                ])
            ],
            'dark' => [
                'data' => json_encode($darkModeData),
                'config' => json_encode([
                    'allowMultiple' => true,
                    'variant' => 'card',
                    'size' => 'md',
                    'colorScheme' => 'indigo',
                    'darkMode' => true,
                    'roundedTop' => true,
                    'headerTextColor' => 'text-white',
                    'headerSubtitleColor' => 'text-indigo-200',
                    'title' => 'Modo Oscuro JSON',
                    'subtitle' => 'Configuración completa via JSON'
                ])
            ]
        ];

        // Datos para ejemplos con bordes mejorados
        $borderExamplesData = [
            [
                'id' => 'border-1',
                'title' => 'Bordes Inteligentes - Característica 1',
                'content' => 'Este acordeón usa el sistema inteligente de bordes para evitar bordes dobles.',
                'icon' => '<svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>',
                'iconPosition' => 'left'
            ],
            [
                'id' => 'border-2',
                'title' => 'Bordes Inteligentes - Característica 2',
                'content' => 'Los bordes se adaptan automáticamente según el contexto y evitan conflictos visuales.',
                'icon' => '<svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                'iconPosition' => 'left'
            ]
        ];

        return view('partials.page9', compact('faqData', 'featuresData', 'supportData', 'pricingData', 'customColorData', 'darkModeData', 'roundedData', 'customTextColorData', 'borderExamplesData', 'accordionConfigs', 'jsonExamples'));
    }
}
