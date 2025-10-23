@props([
    'id' => 'accordion-' . uniqid(),
    'allowMultiple' => false,
    'defaultOpen' => null,
    'animation' => true,
    'animationDuration' => 300,
    'variant' => 'default', // default, bordered, minimal, card
    'size' => 'md', // sm, md, lg
    'items' => [],
    'data' => null, // Datos del controlador (similar a DataTables)
    'jsonData' => null, // Datos en formato JSON
    'jsonConfig' => null, // Configuración en formato JSON
    'config' => [], // Configuración adicional
    'title' => null, // Título del acordeón
    'subtitle' => null, // Subtítulo del acordeón
    'headerClass' => 'bg-white border-b border-gray-200 p-6',
    'containerClass' => 'bg-white rounded-lg shadow-lg',
    'colorScheme' => 'gray', // gray, blue, green, red, yellow, purple, indigo, pink
    'customColors' => [], // Colores personalizados
    'primaryColor' => null, // Color principal directo (ej: 'blue-500')
    'darkMode' => false, // Soporte para modo oscuro
    'roundedTop' => false, // Bordes redondeados en la parte superior
    'headerTextColor' => null, // Color del texto en el header (ej: 'text-white', 'text-gray-900')
    'headerSubtitleColor' => null, // Color del subtítulo en el header
    'borderVariant' => 'default', // default, soft, defined, none, custom
    'containerBorder' => null, // Borde del contenedor (ej: 'border border-gray-200')
    'headerBorder' => null, // Borde del header (ej: 'border-b border-gray-200')
    'itemBorder' => null, // Borde entre items (ej: 'border-b border-gray-100')
    'itemBorderFirst' => null, // Borde del primer item (ej: 'border-t-0')
    'itemBorderLast' => null // Borde del último item (ej: 'border-b-0')
])

@php
    // Presets de colores para Tailwind
    $colorSchemes = [
        'gray' => [
            'primary' => 'gray',
            'primary-50' => 'gray-50',
            'primary-100' => 'gray-100',
            'primary-200' => 'gray-200',
            'primary-300' => 'gray-300',
            'primary-500' => 'gray-500',
            'primary-600' => 'gray-600',
            'primary-700' => 'gray-700',
            'primary-800' => 'gray-800',
            'primary-900' => 'gray-900',
        ],
        'blue' => [
            'primary' => 'blue',
            'primary-50' => 'blue-50',
            'primary-100' => 'blue-100',
            'primary-200' => 'blue-200',
            'primary-300' => 'blue-300',
            'primary-500' => 'blue-500',
            'primary-600' => 'blue-600',
            'primary-700' => 'blue-700',
            'primary-800' => 'blue-800',
            'primary-900' => 'blue-900',
        ],
        'green' => [
            'primary' => 'green',
            'primary-50' => 'green-50',
            'primary-100' => 'green-100',
            'primary-200' => 'green-200',
            'primary-300' => 'green-300',
            'primary-500' => 'green-500',
            'primary-600' => 'green-600',
            'primary-700' => 'green-700',
            'primary-800' => 'green-800',
            'primary-900' => 'green-900',
        ],
        'red' => [
            'primary' => 'red',
            'primary-50' => 'red-50',
            'primary-100' => 'red-100',
            'primary-200' => 'red-200',
            'primary-300' => 'red-300',
            'primary-500' => 'red-500',
            'primary-600' => 'red-600',
            'primary-700' => 'red-700',
            'primary-800' => 'red-800',
            'primary-900' => 'red-900',
        ],
        'yellow' => [
            'primary' => 'yellow',
            'primary-50' => 'yellow-50',
            'primary-100' => 'yellow-100',
            'primary-200' => 'yellow-200',
            'primary-300' => 'yellow-300',
            'primary-500' => 'yellow-500',
            'primary-600' => 'yellow-600',
            'primary-700' => 'yellow-700',
            'primary-800' => 'yellow-800',
            'primary-900' => 'yellow-900',
        ],
        'purple' => [
            'primary' => 'purple',
            'primary-50' => 'purple-50',
            'primary-100' => 'purple-100',
            'primary-200' => 'purple-200',
            'primary-300' => 'purple-300',
            'primary-500' => 'purple-500',
            'primary-600' => 'purple-600',
            'primary-700' => 'purple-700',
            'primary-800' => 'purple-800',
            'primary-900' => 'purple-900',
        ],
        'indigo' => [
            'primary' => 'indigo',
            'primary-50' => 'indigo-50',
            'primary-100' => 'indigo-100',
            'primary-200' => 'indigo-200',
            'primary-300' => 'indigo-300',
            'primary-500' => 'indigo-500',
            'primary-600' => 'indigo-600',
            'primary-700' => 'indigo-700',
            'primary-800' => 'indigo-800',
            'primary-900' => 'indigo-900',
        ],
        'pink' => [
            'primary' => 'pink',
            'primary-50' => 'pink-50',
            'primary-100' => 'pink-100',
            'primary-200' => 'pink-200',
            'primary-300' => 'pink-300',
            'primary-500' => 'pink-500',
            'primary-600' => 'pink-600',
            'primary-700' => 'pink-700',
            'primary-800' => 'pink-800',
            'primary-900' => 'pink-900',
        ]
    ];
    
    // Obtener el esquema de colores
    $colors = $colorSchemes[$colorScheme] ?? $colorSchemes['gray'];
    
    // Si se proporciona un color directo, crear esquema dinámico
    if ($primaryColor) {
        // Extraer el color base (ej: 'blue-500' -> 'blue')
        $colorBase = explode('-', $primaryColor)[0];
        $colors = [
            'primary' => $colorBase,
            'primary-50' => $colorBase . '-50',
            'primary-100' => $colorBase . '-100',
            'primary-200' => $colorBase . '-200',
            'primary-300' => $colorBase . '-300',
            'primary-500' => $primaryColor,
            'primary-600' => $colorBase . '-600',
            'primary-700' => $colorBase . '-700',
            'primary-800' => $colorBase . '-800',
            'primary-900' => $colorBase . '-900',
        ];
    }
    
    // Aplicar colores personalizados si se proporcionan
    if (!empty($customColors)) {
        $colors = array_merge($colors, $customColors);
    }
    
    // Aplicar modo oscuro si está habilitado
    if ($darkMode) {
        $colors = array_merge($colors, [
            'text-primary' => 'gray-100',
            'text-secondary' => 'gray-300',
            'bg-primary' => 'gray-800',
            'bg-secondary' => 'gray-700',
            'border-primary' => 'gray-600',
        ]);
    }
    
    // Aplicar bordes redondeados en la parte superior
    $topRoundedClass = $roundedTop ? 'rounded-t-lg' : '';
    
    // Aplicar colores de texto del header
    $headerTitleClass = $headerTextColor ?: ($darkMode ? 'text-white' : 'text-white');
    $headerSubtitleClass = $headerSubtitleColor ?: ($darkMode ? 'text-gray-200' : 'text-gray-100');
    
    // Variantes estándar de bordes
    $borderVariants = [
        'default' => [
            'container' => "border border-{$colors['primary-200']}",
            'header' => "border-b border-{$colors['primary-200']}",
            'item' => "border-b border-{$colors['primary-100']}",
            'itemFirst' => '',
            'itemLast' => ''
        ],
        'soft' => [
            'container' => "border border-{$colors['primary-100']}",
            'header' => "border-b border-{$colors['primary-100']}",
            'item' => "border-b border-{$colors['primary-50']}",
            'itemFirst' => 'border-t-0',
            'itemLast' => ''
        ],
        'defined' => [
            'container' => "border-2 border-{$colors['primary-300']}",
            'header' => "border-b-2 border-{$colors['primary-300']}",
            'item' => "border-b border-{$colors['primary-200']}",
            'itemFirst' => 'border-t-0',
            'itemLast' => ''
        ],
        'none' => [
            'container' => '',
            'header' => '',
            'item' => '',
            'itemFirst' => '',
            'itemLast' => ''
        ]
    ];
    
    // Aplicar variante estándar o personalizada
    if ($borderVariant === 'custom' || $containerBorder || $headerBorder || $itemBorder) {
        // Usar bordes personalizados
        $defaultContainerBorder = $containerBorder ?: "border border-{$colors['primary-200']}";
        $defaultHeaderBorder = $headerBorder ?: "border-b border-{$colors['primary-200']}";
        $defaultItemBorder = $itemBorder ?: "border-b border-{$colors['primary-100']}";
        $defaultItemBorderFirst = $itemBorderFirst ?: '';
        $defaultItemBorderLast = $itemBorderLast ?: '';
    } else {
        // Usar variante estándar
        $borderConfig = $borderVariants[$borderVariant] ?? $borderVariants['default'];
        $defaultContainerBorder = $borderConfig['container'];
        $defaultHeaderBorder = $borderConfig['header'];
        $defaultItemBorder = $borderConfig['item'];
        $defaultItemBorderFirst = $borderConfig['itemFirst'];
        $defaultItemBorderLast = $borderConfig['itemLast'];
    }
    
    // Variantes con bordes personalizables
    $variants = [
        'default' => "{$defaultContainerBorder} rounded-lg",
        'bordered' => "{$defaultContainerBorder} rounded-lg shadow-sm",
        'minimal' => 'space-y-2',
        'card' => 'space-y-4'
    ];
    
    $sizes = [
        'sm' => 'text-sm',
        'md' => 'text-base',
        'lg' => 'text-lg'
    ];
    
    $containerClass = $variants[$variant] ?? $variants['default'];
    $textSize = $sizes[$size] ?? $sizes['md'];
    
    // Procesar datos JSON si se proporcionan
    $jsonDataArray = null;
    $jsonConfigArray = null;
    
    if ($jsonData) {
        if (is_string($jsonData)) {
            $jsonDataArray = json_decode($jsonData, true);
        } else {
            $jsonDataArray = $jsonData;
        }
    }
    
    if ($jsonConfig) {
        if (is_string($jsonConfig)) {
            $jsonConfigArray = json_decode($jsonConfig, true);
        } else {
            $jsonConfigArray = $jsonConfig;
        }
    }
    
    // Procesar datos del controlador si se proporcionan
    $processedItems = [];
    if ($jsonDataArray) {
        // Usar datos JSON
        foreach ($jsonDataArray as $index => $item) {
            $processedItems[] = [
                'id' => $item['id'] ?? 'item-' . $index,
                'title' => $item['title'] ?? 'Item ' . ($index + 1),
                'content' => $item['content'] ?? '',
                'icon' => $item['icon'] ?? null,
                'iconPosition' => $item['iconPosition'] ?? 'right'
            ];
        }
    } elseif ($data) {
        // Si $data es una colección o array, convertir a formato de items
        foreach ($data as $index => $item) {
            $processedItems[] = [
                'id' => $item['id'] ?? $item->id ?? 'item-' . $index,
                'title' => $item['title'] ?? $item->title ?? $item['name'] ?? $item->name ?? 'Item ' . ($index + 1),
                'content' => $item['content'] ?? $item->content ?? $item['description'] ?? $item->description ?? '',
                'icon' => $item['icon'] ?? $item->icon ?? null,
                'iconPosition' => $item['iconPosition'] ?? $item->icon_position ?? 'right'
            ];
        }
    } else {
        $processedItems = $items;
    }
    
    // Aplicar configuración JSON si se proporciona
    if ($jsonConfigArray) {
        $allowMultiple = $jsonConfigArray['allowMultiple'] ?? $allowMultiple;
        $defaultOpen = $jsonConfigArray['defaultOpen'] ?? $defaultOpen;
        $variant = $jsonConfigArray['variant'] ?? $variant;
        $size = $jsonConfigArray['size'] ?? $size;
        $colorScheme = $jsonConfigArray['colorScheme'] ?? $colorScheme;
        $primaryColor = $jsonConfigArray['primaryColor'] ?? $primaryColor;
        $darkMode = $jsonConfigArray['darkMode'] ?? $darkMode;
        $roundedTop = $jsonConfigArray['roundedTop'] ?? $roundedTop;
        $headerTextColor = $jsonConfigArray['headerTextColor'] ?? $headerTextColor;
        $headerSubtitleColor = $jsonConfigArray['headerSubtitleColor'] ?? $headerSubtitleColor;
        $title = $jsonConfigArray['title'] ?? $title;
        $subtitle = $jsonConfigArray['subtitle'] ?? $subtitle;
    }
    
    // Aplicar configuración adicional
    if (!empty($config)) {
        $allowMultiple = $config['allowMultiple'] ?? $allowMultiple;
        $defaultOpen = $config['defaultOpen'] ?? $defaultOpen;
        $variant = $config['variant'] ?? $variant;
        $size = $config['size'] ?? $size;
    }
@endphp

<div class="{{ $containerClass }}">
    @if($title || $subtitle)
        <div class="{{ $headerClass }} {{ $topRoundedClass }} {{ $defaultHeaderBorder }}">
            @if($title)
                <h2 class="text-xl font-semibold {{ $headerTitleClass }} mb-2">{{ $title }}</h2>
            @endif
            @if($subtitle)
                <p class="{{ $headerSubtitleClass }}">{{ $subtitle }}</p>
            @endif
        </div>
    @endif
    
    <div 
        x-data="accordion({
            allowMultiple: {{ $allowMultiple ? 'true' : 'false' }},
            defaultOpen: {{ $defaultOpen ? "'$defaultOpen'" : 'null' }},
            animation: {{ $animation ? 'true' : 'false' }},
            animationDuration: {{ $animationDuration }}
        })"
        data-accordion-id="{{ $id }}"
        class="accordion-container {{ $containerClass }} {{ $textSize }}"
        @accordion-initialized.window="console.log('Accordion initialized:', $event.detail)"
        @accordion-item-opened.window="console.log('Item opened:', $event.detail)"
        @accordion-item-closed.window="console.log('Item closed:', $event.detail)"
    >
        @if(!empty($processedItems))
            @foreach($processedItems as $index => $item)
                <x-accordion-item 
                    :id="$item['id']"
                    :title="$item['title']"
                    :content="$item['content']"
                    :icon="$item['icon'] ?? null"
                    :icon-position="$item['iconPosition'] ?? 'right'"
                    :variant="$variant"
                    :size="$size"
                    :animation="$animation"
                    :animation-duration="$animationDuration"
                    :colors="$colors"
                    :dark-mode="$darkMode"
                    :item-border="$defaultItemBorder"
                    :item-border-first="$defaultItemBorderFirst"
                    :item-border-last="$defaultItemBorderLast"
                    :is-first-item="$index === 0"
                    :is-last-item="$index === count($processedItems) - 1"
                />
            @endforeach
        @else
            {{ $slot }}
        @endif
    </div>
</div>
