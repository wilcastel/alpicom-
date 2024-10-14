@props([
    'data' => [],
    'columns' => [],
    'actions' => [],
    'searchable' => true,
    'sortable' => true,
    'pagination' => true,
    'perPageOptions' => [5, 10, 20, 50],
    'defaultPerPage' => 10,
    'apiUrl' => null,
    'searchPlaceholder' => 'Buscar...',
    'emptyMessage' => 'No se encontraron registros',
    'tableClass' => '',
    'headerClass' => 'bg-gradient-to-r from-indigo-500 to-indigo-600 text-white',
    'rowClass' => 'hover:bg-indigo-50 transition w-full',
    'showTotal' => true,
    
    // Sistema de personalización
    'theme' => null,
    'headerBg' => null,
    'headerText' => null,
    'headerBorder' => null,
    'paginationBg' => null,
    'paginationHover' => null,
    'paginationText' => null,
    'paginationIcons' => null,
    'rowHover' => null,
    'rowStripe' => null,
    'rowBorder' => null
])

@php
    // Presets de temas
    $themes = [
        'corporate-blue' => [
            'headerBg' => 'bg-gradient-to-r from-blue-500 to-blue-600',
            'headerText' => 'text-white',
            'headerBorder' => 'border-b-2 border-blue-600',
            'paginationBg' => 'bg-blue-500',
            'paginationHover' => 'hover:bg-blue-600',
            'paginationText' => 'text-white',
            'paginationIcons' => ['⬅️', '➡️'],
            'rowHover' => 'hover:bg-blue-50',
            'rowStripe' => 'even:bg-blue-25',
            'rowBorder' => 'border-b border-blue-100'
        ],
        'success-green' => [
            'headerBg' => 'bg-gradient-to-r from-green-500 to-green-600',
            'headerText' => 'text-white',
            'headerBorder' => 'border-b-2 border-green-600',
            'paginationBg' => 'bg-green-500',
            'paginationHover' => 'hover:bg-green-600',
            'paginationText' => 'text-white',
            'paginationIcons' => ['←', '→'],
            'rowHover' => 'hover:bg-green-50',
            'rowStripe' => 'even:bg-green-25',
            'rowBorder' => 'border-b border-green-100'
        ],
        'warning-orange' => [
            'headerBg' => 'bg-gradient-to-r from-orange-500 to-orange-600',
            'headerText' => 'text-white',
            'headerBorder' => 'border-b-2 border-orange-600',
            'paginationBg' => 'bg-orange-500',
            'paginationHover' => 'hover:bg-orange-600',
            'paginationText' => 'text-white',
            'paginationIcons' => ['◀', '▶'],
            'rowHover' => 'hover:bg-orange-50',
            'rowStripe' => 'even:bg-orange-25',
            'rowBorder' => 'border-b border-orange-100'
        ],
        'danger-red' => [
            'headerBg' => 'bg-gradient-to-r from-red-500 to-red-600',
            'headerText' => 'text-white',
            'headerBorder' => 'border-b-2 border-red-600',
            'paginationBg' => 'bg-red-500',
            'paginationHover' => 'hover:bg-red-600',
            'paginationText' => 'text-white',
            'paginationIcons' => ['⏪', '⏩'],
            'rowHover' => 'hover:bg-red-50',
            'rowStripe' => 'even:bg-red-25',
            'rowBorder' => 'border-b border-red-100'
        ],
        'minimal-gray' => [
            'headerBg' => 'bg-gray-100',
            'headerText' => 'text-gray-900',
            'headerBorder' => 'border-b-2 border-gray-300',
            'paginationBg' => 'bg-gray-200',
            'paginationHover' => 'hover:bg-gray-300',
            'paginationText' => 'text-gray-700',
            'paginationIcons' => ['<', '>'],
            'rowHover' => 'hover:bg-gray-50',
            'rowStripe' => 'even:bg-gray-25',
            'rowBorder' => 'border-b border-gray-200'
        ],
        'dark-theme' => [
            'headerBg' => 'bg-gradient-to-r from-gray-800 to-gray-900',
            'headerText' => 'text-white',
            'headerBorder' => 'border-b-2 border-gray-700',
            'paginationBg' => 'bg-gray-700',
            'paginationHover' => 'hover:bg-gray-600',
            'paginationText' => 'text-white',
            'paginationIcons' => ['🌙', '🌙'],
            'rowHover' => 'hover:bg-gray-700',
            'rowStripe' => 'even:bg-gray-900',
            'rowBorder' => 'border-b border-gray-700'
        ]
    ];

    // Aplicar tema si está definido
    $themeStyles = [];
    if ($theme && isset($themes[$theme])) {
        $themeStyles = $themes[$theme];
    }

    // Aplicar estilos personalizados (sobrescriben el tema)
    $finalStyles = [
        'headerBg' => $headerBg ?? $themeStyles['headerBg'] ?? 'bg-gradient-to-r from-indigo-500 to-indigo-600',
        'headerText' => $headerText ?? $themeStyles['headerText'] ?? 'text-white',
        'headerBorder' => $headerBorder ?? $themeStyles['headerBorder'] ?? 'border-b-2 border-indigo-600',
        'paginationBg' => $paginationBg ?? $themeStyles['paginationBg'] ?? 'bg-indigo-500',
        'paginationHover' => $paginationHover ?? $themeStyles['paginationHover'] ?? 'hover:bg-indigo-600',
        'paginationText' => $paginationText ?? $themeStyles['paginationText'] ?? 'text-white',
        'paginationIcons' => $paginationIcons ?? $themeStyles['paginationIcons'] ?? ['⬅️', '➡️'],
        'rowHover' => $rowHover ?? $themeStyles['rowHover'] ?? 'hover:bg-indigo-50',
        'rowStripe' => $rowStripe ?? $themeStyles['rowStripe'] ?? 'even:bg-indigo-25',
        'rowBorder' => $rowBorder ?? $themeStyles['rowBorder'] ?? 'border-b border-indigo-100'
    ];

    // Construir clases finales
    $finalHeaderClass = $finalStyles['headerBg'] . ' ' . $finalStyles['headerText'] . ' ' . $finalStyles['headerBorder'];
    $finalRowClass = $finalStyles['rowHover'] . ' ' . $finalStyles['rowStripe'] . ' ' . $finalStyles['rowBorder'] . ' transition w-full';
    
    // Determinar si es tema oscuro para el contenedor
    $isDarkTheme = $theme === 'dark-theme' || str_contains($finalStyles['headerBg'], 'gray-8') || str_contains($finalStyles['headerBg'], 'gray-9');
    $containerClass = $isDarkTheme ? 'bg-gray-900 border-gray-700' : 'bg-white border-gray-200';
    $tableClass = $isDarkTheme ? 'text-white' : 'text-gray-700';
@endphp

<div 
    x-data="dataTable({
        data: {{ json_encode($data) }},
        columns: {{ json_encode($columns) }},
        actions: {{ json_encode($actions) }},
        apiUrl: {{ json_encode($apiUrl) }},
        searchable: {{ json_encode($searchable) }},
        sortable: {{ json_encode($sortable) }},
        pagination: {{ json_encode($pagination) }},
        perPageOptions: {{ json_encode($perPageOptions) }},
        defaultPerPage: {{ json_encode($defaultPerPage) }},
        searchPlaceholder: {{ json_encode($searchPlaceholder) }},
        emptyMessage: {{ json_encode($emptyMessage) }}
    })" 
    x-init="init()"
    class="p-6 max-w-7xl mx-auto"
>
    <!-- Buscador y controles -->
    @if($searchable || $pagination)
    <div class="flex justify-between items-center mb-4">
        @if($searchable)
        <input 
            x-model="search" 
            type="text" 
            :placeholder="searchPlaceholder" 
            class="border border-gray-300 focus:ring focus:ring-indigo-200 focus:border-indigo-400 rounded-lg px-4 py-2 w-1/3 shadow-sm"
        >
        @endif

        @if($pagination)
        <div class="flex items-center gap-3 text-sm text-gray-600">
            <label>Filas por página:</label>
            <select x-model="perPage" class="border rounded-lg px-2 py-1 focus:ring-indigo-200">
                <template x-for="option in perPageOptions" :key="option">
                    <option :value="option" x-text="option"></option>
                </template>
            </select>

            @if($showTotal)
            <span class="text-gray-500">Total: <span x-text="filteredData.length"></span></span>
            @endif
        </div>
        @endif
    </div>
    @endif

    <!-- Tabla -->
    <div class="overflow-hidden rounded-xl shadow-lg border {{ $containerClass }} {{ $tableClass }}">
        <table class="min-w-full divide-y {{ $isDarkTheme ? 'divide-gray-700' : 'divide-gray-200' }}">
            <thead class="{{ $finalHeaderClass }}">
                <tr>
                    <template x-for="column in columns" :key="column.key">
                        <th 
                            @if($sortable)
                            @click="sort(column.key)" 
                            class="cursor-pointer px-4 py-3 text-left text-sm font-semibold tracking-wider"
                            @else
                            class="px-4 py-3 text-left text-sm font-semibold tracking-wider"
                            @endif
                            :class="column.headerClass || ''"
                        >
                            <span x-text="column.label"></span>
                            <span x-show="sortBy === column.key" x-text="sortAsc ? '🔽' : '🔼'"></span>
                        </th>
                    </template>
                    
                    <!-- Columna de acciones -->
                    <th x-show="actions.length > 0" class="px-4 py-3 text-center text-sm font-semibold tracking-wider w-32">
                        Acciones
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y {{ $isDarkTheme ? 'divide-gray-700' : 'divide-gray-100' }}">
                <template x-for="row in paginatedData" :key="row.id || row[columns[0]?.key]">
                    <tr class="{{ $finalRowClass }}">
                        <template x-for="column in columns" :key="column.key">
                            <td 
                                class="px-4 py-3"
                                :class="column.cellClass || '{{ $isDarkTheme ? 'text-gray-300' : 'text-gray-700' }}'"
                            >
                                <!-- Renderizado personalizado de celdas -->
                                <template x-if="column.render">
                                    <div x-html="column.render(row)"></div>
                                </template>
                                
                                <!-- Renderizado especial para imágenes -->
                                <template x-if="!column.render && column.key === 'image'">
                                    <img :src="getNestedValue(row, column.key)" alt="" class="w-10 h-10 rounded-full border border-gray-300 shadow-sm">
                                </template>
                                
                                <!-- Renderizado por defecto -->
                                <template x-if="!column.render && column.key !== 'image'">
                                    <span x-text="getNestedValue(row, column.key)"></span>
                                </template>
                            </td>
                        </template>
                        
                        <!-- Celda de acciones -->
                        <td x-show="actions.length > 0" class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-2">
                                <template x-for="action in actions" :key="action.key">
                                    <button 
                                        @click="executeAction(action, row)"
                                        :class="action.class || 'bg-blue-500 hover:bg-blue-600 text-white'"
                                        class="px-3 py-1 rounded text-xs font-medium transition"
                                        :title="action.title || action.label"
                                    >
                                        <span x-text="action.icon || action.label"></span>
                                    </button>
                                </template>
                            </div>
                        </td>
                    </tr>
                </template>
                
                <!-- Mensaje cuando no hay datos -->
                <tr x-show="filteredData.length === 0">
                    <td :colspan="columns.length + (actions.length > 0 ? 1 : 0)" class="px-4 py-8 text-center text-gray-500">
                        <span x-text="emptyMessage"></span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    @if($pagination)
    <div class="mt-4 flex justify-center items-center gap-4">
        <button 
            @click="prevPage" 
            :disabled="page === 1"
            class="px-4 py-2 {{ $finalStyles['paginationBg'] }} {{ $finalStyles['paginationText'] }} rounded-lg shadow {{ $finalStyles['paginationHover'] }} disabled:opacity-50 transition"
        >
            {{ $finalStyles['paginationIcons'][0] }} Anterior
        </button>

        <span class="text-gray-600 text-sm">
            Página <span x-text="page"></span> de <span x-text="totalPages"></span>
        </span>

        <button 
            @click="nextPage" 
            :disabled="page === totalPages"
            class="px-4 py-2 {{ $finalStyles['paginationBg'] }} {{ $finalStyles['paginationText'] }} rounded-lg shadow {{ $finalStyles['paginationHover'] }} disabled:opacity-50 transition"
        >
            Siguiente {{ $finalStyles['paginationIcons'][1] }}
        </button>
    </div>
    @endif
</div>
