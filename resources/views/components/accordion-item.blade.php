@props([
    'id' => 'item-' . uniqid(),
    'title' => 'Accordion Item',
    'content' => '',
    'variant' => 'default',
    'size' => 'md',
    'animation' => true,
    'animationDuration' => 300,
    'icon' => null,
    'iconPosition' => 'right', // left, right
    'colors' => [], // Colores del esquema
    'darkMode' => false, // Modo oscuro
    'itemBorder' => null, // Borde del item (ej: 'border-b border-gray-100')
    'itemBorderFirst' => null, // Borde del primer item (ej: 'border-t-0')
    'itemBorderLast' => null, // Borde del último item (ej: 'border-b-0')
    'isFirstItem' => false, // Si es el primer item
    'isLastItem' => false // Si es el último item
])

@php
    // Usar colores por defecto si no se proporcionan
    $defaultColors = [
        'primary-50' => 'gray-50',
        'primary-100' => 'gray-100',
        'primary-200' => 'gray-200',
        'primary-300' => 'gray-300',
        'primary-500' => 'gray-500',
        'primary-600' => 'gray-600',
        'primary-700' => 'gray-700',
        'primary-800' => 'gray-800',
        'primary-900' => 'gray-900',
    ];
    
    $colors = array_merge($defaultColors, $colors);
    
    // Aplicar modo oscuro si está habilitado
    $bgClass = $darkMode ? 'bg-gray-800' : 'bg-white';
    $textClass = $darkMode ? 'text-gray-100' : "text-{$colors['primary-600']}";
    $titleClass = $darkMode ? 'text-white font-semibold' : "text-{$colors['primary-800']} font-semibold";
    $hoverClass = $darkMode ? 'hover:bg-gray-700' : "hover:bg-{$colors['primary-50']}";
    $openClass = $darkMode ? 'group-open:bg-gray-700' : "group-open:bg-{$colors['primary-50']}";
    
    // Sistema simple de bordes personalizables
    $defaultItemBorder = $itemBorder ?: "border-b border-{$colors['primary-100']}";
    $defaultItemBorderFirst = $itemBorderFirst ?: '';
    $defaultItemBorderLast = $itemBorderLast ?: '';
    
    // Aplicar bordes específicos según la posición
    $borderClasses = $defaultItemBorder;
    if ($isFirstItem && $defaultItemBorderFirst) {
        $borderClasses .= " {$defaultItemBorderFirst}";
    }
    if ($isLastItem && $defaultItemBorderLast) {
        $borderClasses .= " {$defaultItemBorderLast}";
    }
    
    $bgLightClass = $darkMode ? 'bg-gray-700' : "bg-{$colors['primary-50']}";
    
    $variants = [
        'default' => [
            'container' => "group {$borderClasses}",
            'summary' => "flex cursor-pointer list-none items-center justify-between p-4 {$hoverClass} {$openClass} transition-colors",
            'content' => "p-4 {$textClass} border-t border-{$colors['primary-100']}"
        ],
        'bordered' => [
            'container' => "group {$borderClasses}",
            'summary' => "flex cursor-pointer list-none items-center justify-between p-4 {$hoverClass} {$openClass} transition-colors",
            'content' => "p-4 {$textClass} {$bgLightClass}"
        ],
        'minimal' => [
            'container' => 'group',
            'summary' => "flex cursor-pointer list-none items-center justify-between p-2 {$hoverClass} {$openClass} transition-colors rounded",
            'content' => "p-2 {$textClass}"
        ],
        'card' => [
            'container' => "group {$bgClass} {$borderClasses} rounded-lg shadow-sm",
            'summary' => "flex cursor-pointer list-none items-center justify-between p-4 {$hoverClass} {$openClass} transition-colors rounded-lg",
            'content' => "p-4 {$textClass} border-t border-{$colors['primary-100']}"
        ]
    ];
    
    $sizes = [
        'sm' => [
            'title' => 'text-sm font-medium',
            'content' => 'text-sm',
            'padding' => 'p-3'
        ],
        'md' => [
            'title' => 'text-base font-semibold',
            'content' => 'text-base',
            'padding' => 'p-4'
        ],
        'lg' => [
            'title' => 'text-lg font-semibold',
            'content' => 'text-lg',
            'padding' => 'p-5'
        ]
    ];
    
    $variantClasses = $variants[$variant] ?? $variants['default'];
    $sizeClasses = $sizes[$size] ?? $sizes['md'];
    
    // Ajustar padding según el tamaño
    $variantClasses['summary'] = str_replace('p-4', $sizeClasses['padding'], $variantClasses['summary']);
    $variantClasses['content'] = str_replace('p-4', $sizeClasses['padding'], $variantClasses['content']);
@endphp

<details 
    x-bind:open="isOpen('{{ $id }}')" 
    class="{{ $variantClasses['container'] }}"
    data-accordion-item="{{ $id }}"
    @if($animation)
        style="transition: all {{ $animationDuration }}ms ease-in-out;"
    @endif
>
    <summary
        x-on:click.prevent="toggle('{{ $id }}')"
        class="{{ $variantClasses['summary'] }} [&::-webkit-details-marker]:hidden"
    >
        <div class="flex items-center space-x-3">
            @if($icon && $iconPosition === 'left')
                <div class="shrink-0">
                    {!! $icon !!}
                </div>
            @endif
            
            <h4 class="{{ $sizeClasses['title'] }} text-left {{ $titleClass }}">
                {{ $title }}
            </h4>
        </div>
        
        <div class="flex items-center space-x-2">
            @if($icon && $iconPosition === 'right')
                <div class="shrink-0">
                    {!! $icon !!}
                </div>
            @endif
            
            <div class="relative size-5 opacity-40">
                <!-- Icono de chevron hacia abajo -->
                <svg
                    class="hi-mini hi-chevron-down absolute inline-block size-5 transition duration-{{ $animationDuration }} ease-out group-open:translate-y-4 group-open:opacity-0"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                    aria-hidden="true"
                >
                    <path
                        fill-rule="evenodd"
                        d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                        clip-rule="evenodd"
                    />
                </svg>
                
                <!-- Icono de chevron hacia arriba -->
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                    class="hi-mini hi-chevron-up absolute inline-block size-5 -translate-y-4 opacity-0 transition duration-{{ $animationDuration }} ease-out group-open:translate-y-0 group-open:opacity-100"
                >
                    <path
                        fill-rule="evenodd"
                        d="M9.47 6.47a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 1 1-1.06 1.06L10 8.06l-3.72 3.72a.75.75 0 0 1-1.06-1.06l4.25-4.25Z"
                        clip-rule="evenodd"
                    />
                </svg>
            </div>
        </div>
    </summary>
    
    <div class="{{ $variantClasses['content'] }} {{ $sizeClasses['content'] }}">
        @if(!empty($content))
            {!! $content !!}
        @else
            {{ $slot }}
        @endif
    </div>
</details>
