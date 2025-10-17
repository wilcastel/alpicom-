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
    'headerBg' => null,
    'headerText' => null,
    'rowClass' => 'hover:bg-indigo-50 transition w-full',
    'paginationBg' => null,
    'paginationHover' => null,
    'paginationText' => null,
    'paginationIcons' => null,
    'rowHover' => null,
    'showTotal' => true,
    'theme' => null
])

@php
    // Sistema de temas simple
    $themes = [
        'corporate-blue' => [
            'headerClass' => 'bg-gradient-to-r from-blue-500 to-blue-600 text-white',
            'rowClass' => 'hover:bg-blue-50 transition w-full',
            'paginationClass' => 'bg-blue-500 hover:bg-blue-600 text-white',
            'paginationIcons' => ['⬅️', '➡️']
        ],
        'success-green' => [
            'headerClass' => 'bg-gradient-to-r from-green-500 to-green-600 text-white',
            'rowClass' => 'hover:bg-green-50 transition w-full',
            'paginationClass' => 'bg-green-500 hover:bg-green-600 text-white',
            'paginationIcons' => ['←', '→']
        ],
        'warning-orange' => [
            'headerClass' => 'bg-gradient-to-r from-orange-500 to-orange-600 text-white',
            'rowClass' => 'hover:bg-orange-50 transition w-full',
            'paginationClass' => 'bg-orange-500 hover:bg-orange-600 text-white',
            'paginationIcons' => ['◀', '▶']
        ],
        'danger-red' => [
            'headerClass' => 'bg-gradient-to-r from-red-500 to-red-600 text-white',
            'rowClass' => 'hover:bg-red-50 transition w-full',
            'paginationClass' => 'bg-red-500 hover:bg-red-600 text-white',
            'paginationIcons' => ['⏪', '⏩']
        ],
        'minimal-gray' => [
            'headerClass' => 'bg-gray-100 text-gray-900',
            'rowClass' => 'hover:bg-gray-50 transition w-full',
            'paginationClass' => 'bg-gray-200 hover:bg-gray-300 text-gray-700',
            'paginationIcons' => ['<', '>']
        ],
        'dark-theme' => [
            'headerClass' => 'bg-gradient-to-r from-gray-800 to-gray-900 text-white',
            'rowClass' => 'hover:bg-gray-700 transition w-full',
            'paginationClass' => 'bg-gray-700 hover:bg-gray-600 text-white',
            'paginationIcons' => ['⬅️', '➡️'],
            'tableClass' => 'bg-gray-900 border-gray-700',
            'bodyClass' => 'bg-gray-900 divide-gray-700',
            'textClass' => 'text-gray-300'
        ]
    ];

    // Aplicar tema si está definido
    $themeStyles = [];
    if ($theme && isset($themes[$theme])) {
        $themeStyles = $themes[$theme];
    }

    // Usar estilos del tema o los por defecto
    $finalHeaderClass = $themeStyles['headerClass'] ?? $headerClass;
    $finalRowClass = $themeStyles['rowClass'] ?? $rowClass;
    $finalPaginationClass = $themeStyles['paginationClass'] ?? 'bg-indigo-500 hover:bg-indigo-600 text-white';
    $finalPaginationIcons = $themeStyles['paginationIcons'] ?? ['⬅️', '➡️'];
    $finalTableClass = $themeStyles['tableClass'] ?? '';
    $finalBodyClass = $themeStyles['bodyClass'] ?? 'divide-y divide-gray-100';
    $finalTextClass = $themeStyles['textClass'] ?? 'text-gray-600';
    
    // Aplicar personalizaciones específicas si están definidas
    if ($headerBg) {
        $finalHeaderClass = $headerBg . ($headerText ? ' ' . $headerText : ' text-white');
    }
    if ($paginationBg) {
        $finalPaginationClass = $paginationBg . ($paginationHover ? ' ' . $paginationHover : '') . ($paginationText ? ' ' . $paginationText : ' text-white');
    }
    if ($paginationIcons) {
        $finalPaginationIcons = is_string($paginationIcons) ? json_decode($paginationIcons, true) : $paginationIcons;
    }
    if ($rowHover) {
        $finalRowClass = $rowHover . ' transition w-full';
    }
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
    <div class="overflow-hidden rounded-xl shadow-lg border border-gray-200 bg-white {{ $tableClass }} {{ $finalTableClass }}">
        <table class="min-w-full {{ $finalBodyClass }}">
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
            <tbody class="{{ $finalBodyClass }}">
                <template x-for="row in paginatedData" :key="row.id || row[columns[0]?.key]">
                    <tr class="{{ $finalRowClass }}">
                        <template x-for="column in columns" :key="column.key">
                            <td 
                                class="px-4 py-3 {{ $finalTextClass }}"
                                :class="column.cellClass || ''"
                            >
                                <!-- Renderizado usando función si existe -->
                                <template x-if="typeof column.render === 'function'">
                                    <span x-html="column.render(row, column)"></span>
                                </template>
                                
                                <!-- Renderizado por tipo de columna (strings) -->
                                <template x-if="column.render === 'statusBadge'">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium" 
                                          :class="{
                                              'bg-green-100 text-green-800': getNestedValue(row, column.key) === 'Alive' || getNestedValue(row, column.key) === 'Activo',
                                              'bg-red-100 text-red-800': getNestedValue(row, column.key) === 'Dead' || getNestedValue(row, column.key) === 'Inactivo',
                                              'bg-yellow-100 text-yellow-800': getNestedValue(row, column.key) === 'Pendiente',
                                              'bg-gray-100 text-gray-800': getNestedValue(row, column.key) === 'unknown'
                                          }"
                                          x-text="getNestedValue(row, column.key)"></span>
                                </template>
                                
                                <template x-if="column.render === 'priorityBadge'">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium" 
                                          :class="{
                                              'bg-red-100 text-red-800': getNestedValue(row, column.key) === 'Alta',
                                              'bg-yellow-100 text-yellow-800': getNestedValue(row, column.key) === 'Media',
                                              'bg-green-100 text-green-800': getNestedValue(row, column.key) === 'Baja'
                                          }"
                                          x-text="getNestedValue(row, column.key)"></span>
                                </template>
                                
                                <template x-if="column.render === 'currency'">
                                    <span class="text-green-600 font-semibold" 
                                          x-text="'$' + parseFloat(getNestedValue(row, column.key)).toFixed(2)"></span>
                                </template>
                                
                                <template x-if="column.render === 'date'">
                                    <span x-text="new Date(getNestedValue(row, column.key)).toLocaleDateString('es-ES')"></span>
                                </template>
                                
                                <template x-if="column.render === 'originName'">
                                    <span x-text="getNestedValue(row, column.key + '.name') || getNestedValue(row, column.key) || 'Desconocido'"></span>
                                </template>
                                
                                <template x-if="column.render === 'locationName'">
                                    <span x-text="getNestedValue(row, column.key + '.name') || getNestedValue(row, column.key) || 'Desconocido'"></span>
                                </template>
                                
                                <template x-if="column.render === 'actions'">
                                    <div class="flex space-x-2">
                                        <button class="p-1 text-blue-600 hover:bg-blue-100 rounded" title="Ver">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </button>
                                        <button class="p-1 text-orange-600 hover:bg-orange-100 rounded" title="Editar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </button>
                                        <button class="p-1 text-red-600 hover:bg-red-100 rounded" title="Eliminar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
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
            class="px-4 py-2 {{ $finalPaginationClass }} rounded-lg shadow disabled:opacity-50 transition"
        >
            {{ $finalPaginationIcons[0] }} Anterior
        </button>

        <span class="{{ $finalTextClass }} text-sm">
            Página <span x-text="page"></span> de <span x-text="totalPages"></span>
        </span>

        <button 
            @click="nextPage" 
            :disabled="page === totalPages"
            class="px-4 py-2 {{ $finalPaginationClass }} rounded-lg shadow disabled:opacity-50 transition"
        >
            Siguiente {{ $finalPaginationIcons[1] }}
        </button>
    </div>
    @endif
</div>