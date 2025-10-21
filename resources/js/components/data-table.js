// Función global para obtener clases CSS según el estado
window.getStatusClass = function(status) {
    const statusClasses = {
        'Activo': 'bg-green-100 text-green-800',
        'Inactivo': 'bg-red-100 text-red-800',
        'Pendiente': 'bg-yellow-100 text-yellow-800',
        'Completada': 'bg-green-100 text-green-800',
        'En Progreso': 'bg-blue-100 text-blue-800',
        'Cancelada': 'bg-gray-100 text-gray-800',
        // Estados de Rick and Morty
        'Alive': 'bg-green-100 text-green-800',
        'Dead': 'bg-red-100 text-red-800',
        'unknown': 'bg-gray-100 text-gray-800'
    };
    return statusClasses[status] || 'bg-gray-100 text-gray-800';
};

// Renderizadores predefinidos reutilizables para celdas del DataTable
// Se pueden referenciar desde columnas con render: 'statusBadge', 'price', 'actions', etc.
window.DataTableRenderers = {
    // Badge de estado con colores
    statusBadge(row, column) {
        console.log('statusBadge called with:', { row, column, key: column?.key });
        const getStatusClass = window.getStatusClass;
        const status = row[column.key] || '';
        console.log('statusBadge result:', status);
        return `<span class="inline-block px-2 py-1 rounded text-xs font-semibold ${getStatusClass(status)}">${status}</span>`;
    },

    // Formato de precio con símbolo configurable (por defecto: $)
    price(row, column) {
        const price = parseFloat(row[column.key] || 0);
        const symbol = (column?.symbol || column?.options?.symbol || '$');
        return `<span class="text-green-600 font-semibold">${symbol}${price.toFixed(2)}</span>`;
    },

    // Formato de moneda (dólares)
    currency(row, column) {
        const amount = parseFloat(row[column.key] || 0);
        const symbol = (column?.symbol || column?.options?.symbol || '$');
        return `<span class="text-green-600 font-semibold">${symbol}${amount.toFixed(2)}</span>`;
    },

    // Formato de fecha
    date(row, column) {
        const date = row[column.key] || '';
        if (!date) return '';
        const dateObj = new Date(date);
        return dateObj.toLocaleDateString('es-ES');
    },

    // Formato de fecha y hora
    datetime(row, column) {
        const date = row?.date || row?.created_at || row?.updated_at || '';
        if (!date) return '';
        const dateObj = new Date(date);
        return dateObj.toLocaleString('es-ES');
    },

    // Badge de prioridad
    priorityBadge(row, column) {
        const priority = row[column.key] || '';
        const priorityClasses = {
            'Alta': 'bg-red-100 text-red-800',
            'Media': 'bg-yellow-100 text-yellow-800',
            'Baja': 'bg-green-100 text-green-800'
        };
        const classes = priorityClasses[priority] || 'bg-gray-100 text-gray-800';
        return `<span class="inline-block px-2 py-1 rounded text-xs font-semibold ${classes}">${priority}</span>`;
    },

    // Acciones básicas: ver, editar, eliminar
    actions(row) {
        const id = row?.id ?? '';
        return `
            <div class="flex items-center gap-2 justify-center">
                <button class="px-2 py-1 rounded text-xs bg-blue-500 hover:bg-blue-600 text-white" title="Ver"
                        onclick="window.openModal ? window.openModal('view-${id}') : null">
                    👁️
                </button>
                <button class="px-2 py-1 rounded text-xs bg-amber-500 hover:bg-amber-600 text-white" title="Editar"
                        onclick="window.openModal ? window.openModal('edit-${id}') : null">
                    ✏️
                </button>
                <button class="px-2 py-1 rounded text-xs bg-rose-500 hover:bg-rose-600 text-white" title="Eliminar"
                        onclick="window.deleteItem ? window.deleteItem(${id}) : alert('Eliminar ' + ${id})">
                    🗑️
                </button>
            </div>
        `;
    },

    // Acciones para tareas específicas
    taskActions(row) {
        const id = row?.id ?? '';
        return `
            <div class="flex items-center gap-2 justify-center">
                <button class="px-2 py-1 rounded text-xs bg-blue-500 hover:bg-blue-600 text-white" title="Ver"
                        onclick="window.openModal ? window.openModal('view-task-${id}') : null">
                    👁️
                </button>
                <button class="px-2 py-1 rounded text-xs bg-amber-500 hover:bg-amber-600 text-white" title="Editar"
                        onclick="window.openModal ? window.openModal('edit-task-${id}') : null">
                    ✏️
                </button>
                <button class="px-2 py-1 rounded text-xs bg-rose-500 hover:bg-rose-600 text-white" title="Eliminar"
                        onclick="window.deleteTask ? window.deleteTask(${id}) : alert('Eliminar ' + ${id})">
                    🗑️
                </button>
            </div>
        `;
    },

    // Renderizador para origen (Rick and Morty)
    originName(row, column) {
        console.log('originName called with:', { row, column, key: column?.key });
        const value = row[column.key];
        console.log('originName value:', value);
        if (typeof value === 'object' && value.name) {
            return value.name;
        }
        return value || 'Desconocido';
    },

    // Renderizador para ubicación (Rick and Morty)
    locationName(row, column) {
        const value = row[column.key];
        if (typeof value === 'object' && value.name) {
            return value.name;
        }
        return value || 'Desconocido';
    }
};

// Componente DataTable para Alpine.js
document.addEventListener('alpine:init', () => {
    Alpine.data('dataTable', (config = {}) => ({
        // Configuración
        data: config.data || [],
        columns: config.columns || [],
        actions: config.actions || [],
        apiUrl: config.apiUrl || null,
        searchable: config.searchable !== false,
        sortable: config.sortable !== false,
        pagination: config.pagination !== false,
        perPageOptions: config.perPageOptions || [5, 10, 20, 50],
        defaultPerPage: config.defaultPerPage || 10,
        searchPlaceholder: config.searchPlaceholder || 'Buscar...',
        emptyMessage: config.emptyMessage || 'No se encontraron registros',

        // Estado
        search: '',
        sortBy: null,
        sortAsc: true,
        page: 1,
        perPage: config.defaultPerPage || 10,
        rows: [],
        loading: false,

        // Inicialización
        async init() {
            this.perPage = this.defaultPerPage;

            // Compilar funciones de render si vienen como string desde PHP/Blade
            this.compileRenderFunctions();
            
            // Si hay datos estáticos, usarlos
            if (this.data && this.data.length > 0) {
                this.rows = this.data;
            }
            // Si hay URL de API, cargar datos
            else if (this.apiUrl) {
                await this.fetchData();
            }

            // Establecer columna de ordenamiento por defecto
            if (this.columns.length > 0 && !this.sortBy) {
                this.sortBy = this.columns[0].key;
            }
        },
        // Convierte column.render de string o alias a función ejecutable
        compileRenderFunctions() {
            if (!Array.isArray(this.columns)) return;
            this.columns = this.columns.map((column) => {
                if (column && typeof column.render === 'string') {
                    try {
                        const renderString = column.render.trim();
                        
                        // 1. Alias a renderizadores predefinidos (ej: 'statusBadge', 'taskActions')
                        if (window.DataTableRenderers && typeof window.DataTableRenderers[renderString] === 'function') {
                            const renderer = window.DataTableRenderers[renderString];
                            // Envolver para pasar también la definición de columna (opciones)
                            column.render = (row) => renderer(row, column);
                        }
                        // 2. Arrow function personalizada (ej: 'row => `€${parseFloat(row.price).toFixed(2)}`')
                        else if (renderString.startsWith('row =>') || renderString.startsWith('(row)')) {
                            try {
                                // Usar new Function para evitar problemas de contexto con eval
                                column.render = new Function('row', `return ${renderString.replace(/^row\s*=>\s*/, '')}`);
                            } catch (e) {
                                console.error('Error creating arrow function:', e, renderString);
                                column.render = null;
                            }
                        }
                        // 3. Función personalizada con nombre (ej: 'customPriceRenderer')
                        else if (window[renderString] && typeof window[renderString] === 'function') {
                            column.render = window[renderString];
                        }
                        // 4. Si no coincide con nada, mantener como string para debug
                        else {
                            console.warn(`Render function "${renderString}" not found. Available options:`, {
                                predefined: Object.keys(window.DataTableRenderers || {}),
                                custom: Object.keys(window).filter(key => typeof window[key] === 'function' && key.includes('Render'))
                            });
                        }
                    } catch (e) {
                        console.error('Error compiling render function:', e, column.render);
                        column.render = null;
                    }
                }
                return column;
            });
        },

        // Cargar datos desde API
        async fetchData() {
            if (!this.apiUrl) return;
            
            this.loading = true;
            try {
                const response = await fetch(this.apiUrl);
                const result = await response.json();
                
                // Manejar diferentes formatos de respuesta
                if (result.data) {
                    this.rows = result.data;
                } else if (result.results) {
                    this.rows = result.results;
                } else if (Array.isArray(result)) {
                    this.rows = result;
                } else {
                    this.rows = [];
                }

                // Emitir evento cuando se carguen los datos
                this.$dispatch('data-table-loaded', { data: this.rows });
            } catch (error) {
                console.error('Error al cargar datos:', error);
                this.rows = [];
            } finally {
                this.loading = false;
            }
        },

        // Obtener valor anidado (ej: user.profile.name)
        getNestedValue(obj, path) {
            return path.split('.').reduce((current, key) => {
                return current && current[key] !== undefined ? current[key] : '';
            }, obj);
        },

        // Obtener valor anidado (ej: user.profile.name)
        getNestedValue(obj, path) {
            return path.split('.').reduce((current, key) => {
                return current && current[key] !== undefined ? current[key] : '';
            }, obj);
        },

        // Renderizar contenido de celda (método del componente)
        renderCellContent(column, row) {
            console.log('renderCellContent called with:', { column, row });
            return window.renderDataTableCell(column, row);
        },

        // Datos filtrados
        get filteredData() {
            if (!this.searchable || !this.search) {
                return this.sortedData;
            }

            return this.sortedData.filter(row => {
                return this.columns.some(column => {
                    const value = this.getNestedValue(row, column.key);
                    return value.toString().toLowerCase().includes(this.search.toLowerCase());
                });
            });
        },

        // Datos ordenados
        get sortedData() {
            if (!this.sortable || !this.sortBy) {
                return this.rows;
            }

            return [...this.rows].sort((a, b) => {
                const aVal = this.getNestedValue(a, this.sortBy);
                const bVal = this.getNestedValue(b, this.sortBy);
                
                // Manejar diferentes tipos de datos
                if (typeof aVal === 'number' && typeof bVal === 'number') {
                    return this.sortAsc ? aVal - bVal : bVal - aVal;
                }
                
                const aStr = aVal.toString().toLowerCase();
                const bStr = bVal.toString().toLowerCase();
                
                return this.sortAsc 
                    ? aStr.localeCompare(bStr, 'es')
                    : bStr.localeCompare(aStr, 'es');
            });
        },

        // Total de páginas
        get totalPages() {
            if (!this.pagination) return 1;
            return Math.ceil(this.filteredData.length / this.perPage);
        },

        // Datos paginados
        get paginatedData() {
            if (!this.pagination) {
                return this.filteredData;
            }

            const start = (this.page - 1) * this.perPage;
            return this.filteredData.slice(start, start + Number(this.perPage));
        },

        // Ordenar
        sort(column) {
            if (!this.sortable) return;
            
            if (this.sortBy === column) {
                this.sortAsc = !this.sortAsc;
            } else {
                this.sortBy = column;
                this.sortAsc = true;
            }
            this.page = 1; // Reset a la primera página
        },

        // Navegación de páginas
        nextPage() {
            if (this.page < this.totalPages) {
                this.page++;
            }
        },

        prevPage() {
            if (this.page > 1) {
                this.page--;
            }
        },

        // Ir a página específica
        goToPage(pageNumber) {
            if (pageNumber >= 1 && pageNumber <= this.totalPages) {
                this.page = pageNumber;
            }
        },

        // Actualizar datos
        updateData(newData) {
            this.rows = newData;
            this.page = 1; // Reset a la primera página
        },

        // Refrescar datos desde API
        async refresh() {
            if (this.apiUrl) {
                await this.fetchData();
            }
        },

        // Ejecutar acción
        executeAction(action, row) {
            if (action.callback && typeof action.callback === 'function') {
                action.callback(row);
            } else if (action.url) {
                // Redirección a URL
                if (action.method === 'DELETE') {
                    if (confirm(action.confirmMessage || '¿Estás seguro?')) {
                        this.deleteRecord(action.url, row);
                    }
                } else {
                    window.location.href = this.buildUrl(action.url, row);
                }
            } else if (action.event) {
                // Disparar evento personalizado
                this.$dispatch(action.event, { row, action });
            }
        },

        // Construir URL con parámetros
        buildUrl(url, row) {
            return url.replace(/:(\w+)/g, (match, key) => {
                return row[key] || match;
            });
        },

        // Eliminar registro
        async deleteRecord(url, row) {
            try {
                const response = await fetch(this.buildUrl(url, row), {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                        'Content-Type': 'application/json',
                    }
                });

                if (response.ok) {
                    // Refrescar datos
                    await this.refresh();
                    // Mostrar mensaje de éxito
                    this.$dispatch('success', { message: 'Registro eliminado correctamente' });
                } else {
                    throw new Error('Error al eliminar');
                }
            } catch (error) {
                console.error('Error:', error);
                this.$dispatch('error', { message: 'Error al eliminar el registro' });
            }
        }
    }));
});

// Renderizadores personalizados para Rick and Morty API
document.addEventListener('alpine:init', () => {
    // Renderizador para extraer el nombre del origen
    window.renderOriginName = function(value) {
        if (typeof value === 'object' && value.name) {
            return value.name;
        }
        return value || 'Desconocido';
    };

    // Renderizador para extraer el nombre de la ubicación
    window.renderLocationName = function(value) {
        if (typeof value === 'object' && value.name) {
            return value.name;
        }
        return value || 'Desconocido';
    };

    // Renderizador mejorado para estados de Rick and Morty
    window.getRickMortyStatusClass = function(status) {
        const statusClasses = {
            'Alive': 'bg-green-100 text-green-800',
            'Dead': 'bg-red-100 text-red-800',
            'unknown': 'bg-gray-100 text-gray-800'
        };
        return statusClasses[status] || 'bg-gray-100 text-gray-800';
    };

    // Función global para renderizar celdas del data table
    window.renderDataTableCell = function(column, row) {
        console.log('renderDataTableCell called with:', { column, row, columnKey: column?.key });
        
        // Si row es undefined, retornar mensaje de error
        if (!row) {
            console.error('Row is undefined for column:', column?.key);
            return '<span class="text-red-500">Error: No data</span>';
        }
        
        // Función auxiliar para obtener valores anidados
        const getNestedValue = (obj, path) => {
            return path.split('.').reduce((current, key) => {
                return current && current[key] !== undefined ? current[key] : '';
            }, obj);
        };

        const value = getNestedValue(row, column.key);
        
        console.log('renderDataTableCell processing:', { 
            column: column.render, 
            columnType: typeof column.render,
            value, 
            row 
        });
        
        // Si el render es una función global
        if (typeof column.render === 'string' && window[column.render]) {
            console.log('Using global function:', column.render);
            return window[column.render](value);
        }
        
        // Si el render es una función directa
        if (typeof column.render === 'function') {
            console.log('Using direct function, render value:', column.render);
            return column.render(value);
        }
        
        // Si es un renderizador especial
        console.log('Using switch case for:', column.render);
        switch (column.render) {
            case 'statusBadge':
                const statusClass = window.getStatusClass ? window.getStatusClass(value) : 'bg-gray-100 text-gray-800';
                return `<span class="px-2 py-1 rounded-full text-xs font-medium ${statusClass}">${value}</span>`;
            
            case 'priorityBadge':
                const priorityClasses = {
                    'Alta': 'bg-red-100 text-red-800',
                    'Media': 'bg-yellow-100 text-yellow-800',
                    'Baja': 'bg-green-100 text-green-800'
                };
                const priorityClass = priorityClasses[value] || 'bg-gray-100 text-gray-800';
                return `<span class="px-2 py-1 rounded-full text-xs font-medium ${priorityClass}">${value}</span>`;
            
            case 'currency':
                return `$${parseFloat(value).toFixed(2)}`;
            
            case 'date':
                return new Date(value).toLocaleDateString('es-ES');
            
            case 'actions':
                return `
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
                `;
            
            case 'originName':
                return window.renderOriginName ? window.renderOriginName(value) : value;
            
            case 'locationName':
                return window.renderLocationName ? window.renderLocationName(value) : value;
            
            default:
                return value;
        }
    };
});
