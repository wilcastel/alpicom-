@props([
    'id' => 'modal',
    'title' => 'Modal',
    'size' => 'md', // sm, md, lg, xl, full
    'closable' => true,
    'backdrop' => true,
    'animation' => 'fade', // fade, slide, scale
    'persistent' => false, // Si true, no se cierra al hacer click fuera
    'headerClass' => '',
    'bodyClass' => '',
    'footerClass' => '',
    'showCloseButton' => true,
    'closeOnEscape' => true
])

@php
    $sizeClasses = [
        'sm' => 'max-w-md',
        'md' => 'max-w-lg',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-4xl',
        'full' => 'max-w-full mx-4'
    ];
    
    $animationClasses = [
        'fade' => 'transition-opacity duration-300',
        'slide' => 'transition-transform duration-300 transform',
        'scale' => 'transition-all duration-300 transform'
    ];
@endphp

<div 
    x-data="modal({
        id: '{{ $id }}',
        closable: {{ json_encode($closable) }},
        backdrop: {{ json_encode($backdrop) }},
        persistent: {{ json_encode($persistent) }},
        closeOnEscape: {{ json_encode($closeOnEscape) }}
    })"
    x-show="isOpen"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @keydown.escape.window="close()"
    class="fixed inset-0 z-50 overflow-y-auto"
    style="display: none;"
    x-init="console.log('Modal inicializado con ID:', '{{ $id }}')"
>
    <!-- Backdrop -->
    <div 
        x-show="isOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="!persistent && close()"
        class="fixed inset-0 bg-gray-500 bg-opacity-75 {{ $animationClasses[$animation] }}"
    ></div>

    <!-- Modal Container -->
    <div class="flex min-h-full items-center justify-center p-4">
        <div 
            x-show="isOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform scale-95"
            x-transition:enter-end="opacity-100 transform scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform scale-100"
            x-transition:leave-end="opacity-0 transform scale-95"
            class="relative w-full {{ $sizeClasses[$size] }} transform overflow-hidden rounded-lg bg-white shadow-xl"
        >
            <!-- Header -->
            <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 {{ $headerClass }}">
                <h3 class="text-lg font-semibold text-gray-900" x-text="title">
                    {{ $title }}
                </h3>
                
                @if($showCloseButton && $closable)
                <button 
                    @click="close()"
                    class="text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 rounded-full p-1"
                >
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                @endif
            </div>

            <!-- Body -->
            <div class="px-6 py-4 {{ $bodyClass }}">
                {{ $slot }}
            </div>

            <!-- Footer -->
            @if(isset($footer))
            <div class="flex items-center justify-end gap-3 border-t border-gray-200 px-6 py-4 {{ $footerClass }}">
                {{ $footer }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Trigger (opcional) -->
@if(isset($trigger))
<div @click="open()" class="cursor-pointer">
    {{ $trigger }}
</div>
@endif

