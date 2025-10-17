<!-- Dashboard Section -->
<div x-show="activeSection === 'page1'" class="space-y-6">
    <header>
        <h1 class="text-2xl font-bold text-gray-800">Datatables con Arrays</h1>
        <p class="text-gray-600">Ejemplo usando el componente con datos estáticos de un array PHP</p>
    </header>
    <!-- Documentación del Componente -->
    <div class="mb-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h2 class="text-xl font-bold text-blue-900 mb-4">📚 Documentación - Componente Data-Table</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Uso Básico -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">🚀 Uso Básico</h3>
                <div class="bg-gray-900 rounded-lg p-3 text-green-400 font-mono text-sm overflow-x-auto">
                    <pre>&lt;x-data-table 
    :data="$data" 
    :columns="$columns" 
    theme="corporate-blue"
    search-placeholder="🔍 Buscar..."
    :default-per-page="5" /&gt;</pre>
                </div>
            </div>

            <!-- Temas Disponibles -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">🎨 Temas Disponibles</h3>
                <ul class="text-sm text-blue-700 space-y-1">
                    <li>• <code class="bg-blue-100 px-1 rounded">corporate-blue</code> - Azul corporativo</li>
                    <li>• <code class="bg-blue-100 px-1 rounded">success-green</code> - Verde de éxito</li>
                    <li>• <code class="bg-blue-100 px-1 rounded">warning-orange</code> - Naranja advertencia</li>
                    <li>• <code class="bg-blue-100 px-1 rounded">danger-red</code> - Rojo peligro</li>
                    <li>• <code class="bg-blue-100 px-1 rounded">minimal-gray</code> - Gris minimalista</li>
                    <li>• <code class="bg-blue-100 px-1 rounded">dark-theme</code> - 🌙 Tema oscuro</li>
                </ul>
            </div>
        </div>

        <!-- Personalización Granular -->
        <div class="mt-6">
            <h3 class="font-semibold text-blue-800 mb-3">⚙️ Personalización Granular</h3>
            <div class="bg-gray-900 rounded-lg p-3 text-green-400 font-mono text-sm overflow-x-auto">
                <pre>&lt;x-data-table 
    :data="$data" 
    :columns="$columns"
    header-bg="bg-gradient-to-r from-purple-500 to-purple-600"
    header-text="text-white"
    pagination-bg="bg-purple-500"
    pagination-hover="hover:bg-purple-600"
    pagination-icons='["👈", "👉"]'
    row-hover="hover:bg-purple-50"
    search-placeholder="🔍 Buscar..."
    :default-per-page="5" /&gt;</pre>
            </div>
        </div>

        <!-- Props Disponibles -->
        <div class="mt-6">
            <h3 class="font-semibold text-blue-800 mb-3">📋 Props Disponibles</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <h4 class="font-medium text-blue-700 mb-2">Datos y Configuración:</h4>
                    <ul class="text-blue-600 space-y-1">
                        <li>• <code>:data</code> - Array de datos</li>
                        <li>• <code>:columns</code> - Configuración de columnas</li>
                        <li>• <code>:actions</code> - Acciones por fila</li>
                        <li>• <code>:default-per-page</code> - Filas por página</li>
                        <li>• <code>:per-page-options</code> - Opciones de paginación</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-medium text-blue-700 mb-2">Personalización Visual:</h4>
                    <ul class="text-blue-600 space-y-1">
                        <li>• <code>theme</code> - Tema predefinido</li>
                        <li>• <code>header-bg</code> - Color header</li>
                        <li>• <code>pagination-bg</code> - Color botones</li>
                        <li>• <code>pagination-icons</code> - Iconos personalizados</li>
                        <li>• <code>row-hover</code> - Color hover filas</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Funcionalidades Incluidas -->
        <div class="mt-6 bg-green-50 border border-green-200 rounded-lg p-4">
            <h4 class="font-semibold text-green-800 mb-3">🚀 Funcionalidades Incluidas (Automáticas)</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <h5 class="font-medium text-green-700 mb-2">Búsqueda:</h5>
                    <ul class="text-green-600 space-y-1">
                        <li>• Búsqueda en tiempo real</li>
                        <li>• Busca en todas las columnas</li>
                        <li>• Placeholder personalizable</li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-medium text-green-700 mb-2">Ordenamiento:</h5>
                    <ul class="text-green-600 space-y-1">
                        <li>• Click en headers para ordenar</li>
                        <li>• Ordenamiento ascendente/descendente</li>
                        <li>• Indicadores visuales (🔽🔼)</li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-medium text-green-700 mb-2">Paginación:</h5>
                    <ul class="text-green-600 space-y-1">
                        <li>• Navegación entre páginas</li>
                        <li>• Filas por página configurables</li>
                        <li>• Contador de páginas</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Limitaciones y Capacidades -->
        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <h4 class="font-semibold text-green-800 mb-3">✅ Se Puede Personalizar</h4>
                <ul class="text-sm text-green-700 space-y-1">
                    <li>• Colores de header (gradientes, sólidos)</li>
                    <li>• Colores de botones de paginación</li>
                    <li>• Iconos de navegación (emojis, símbolos)</li>
                    <li>• Efectos hover en filas</li>
                    <li>• Filas alternadas (zebra striping)</li>
                    <li>• Bordes y sombras</li>
                    <li>• Texto del buscador y mensajes</li>
                    <li>• Número de filas por página</li>
                    <li>• Clases CSS personalizadas</li>
                </ul>
            </div>
            
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <h4 class="font-semibold text-yellow-800 mb-3">⚠️ Limitaciones de Personalización</h4>
                <ul class="text-sm text-yellow-700 space-y-1">
                    <li>• Estructura HTML de la tabla (fija)</li>
                    <li>• Comportamiento de Alpine.js (interno)</li>
                    <li>• Responsive design básico (automático)</li>
                    <li>• Accesibilidad (ARIA labels fijos)</li>
                    <li>• Lógica de filtrado (interna)</li>
                </ul>
                <p class="text-xs text-yellow-600 mt-2">
                    <strong>Nota:</strong> Las funcionalidades como ordenamiento, paginación y búsqueda 
                    están incluidas y funcionan automáticamente.
                </p>
            </div>
        </div>

        <!-- Debug: Verificar datos -->
        <details class="mt-6">
            <summary class="cursor-pointer text-blue-600 font-medium">🔍 Ver datos de ejemplo</summary>
            <div class="mt-3 p-3 bg-white rounded border">
                <p class="text-sm text-gray-600 mb-2">Total de datos: {{ count($data) }} | Total de columnas: {{ count($columns) }}</p>
                <pre class="text-xs bg-gray-100 p-2 rounded overflow-x-auto">{{ json_encode($data, JSON_PRETTY_PRINT) }}</pre>
            </div>
        </details>
    </div>

    <!-- Ejemplo 1: Tema predefinido -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">1. Tema "corporate-blue" (predefinido)</h3>
        <x-data-table 
            :data="$data" 
            :columns="$columns" 
            theme="corporate-blue"
            search-placeholder="🔍 Buscar usuarios..." 
            empty-message="No se encontraron usuarios" 
            :default-per-page="5" />
    </div>

    <!-- Ejemplo 2: Tema personalizado -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">2. Tema "success-green" (predefinido)</h3>
        <x-data-table 
            :data="$data" 
            :columns="$columns" 
            theme="success-green"
            search-placeholder="🔍 Buscar usuarios..." 
            empty-message="No se encontraron usuarios" 
            :default-per-page="5" />
    </div>

    <!-- Ejemplo 3: Personalización granular -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">3. Personalización granular (púrpura)</h3>
        <x-data-table 
            :data="$data" 
            :columns="$columns" 
            header-bg="bg-gradient-to-r from-purple-500 to-purple-600"
            header-text="text-white"
            pagination-bg="bg-purple-500"
            pagination-hover="hover:bg-purple-600"
            pagination-text="text-white"
            pagination-icons='["👈", "👉"]'
            row-hover="hover:bg-purple-50"
            search-placeholder="🔍 Buscar usuarios..." 
            empty-message="No se encontraron usuarios" 
            :default-per-page="5" />
    </div>

    <!-- Ejemplo 4: Tema minimalista -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">4. Tema "minimal-gray" (predefinido)</h3>
        <x-data-table 
            :data="$data" 
            :columns="$columns" 
            theme="minimal-gray"
            search-placeholder="🔍 Buscar usuarios..." 
            empty-message="No se encontraron usuarios" 
            :default-per-page="5" />
    </div>

    <!-- Ejemplo 5: Tema oscuro -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">5. Tema "dark-theme" (predefinido)</h3>
    <x-data-table 
        :data="$data" 
        :columns="$columns" 
            theme="dark-theme"
        search-placeholder="🔍 Buscar usuarios..." 
        empty-message="No se encontraron usuarios" 
            :default-per-page="5" />
    </div>
    <!-- Ejemplo 6: Personalizando el header -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">6. gradiente de colores en el header</h3>
    <x-data-table 
    :data="$data" 
    :columns="$columns"
    header-bg="bg-gradient-to-r from-slate-500 to-yellow-600"
    header-text="text-white"
    pagination-bg="bg-slate-500"
    pagination-hover="hover:bg-slate-600"
    pagination-icons='["👈", "👉"]'
    row-hover="hover:bg-slate-50"
    search-placeholder="🔍 Buscar usuarios..." 
    empty-message="No se encontraron usuarios" 
    :default-per-page="5" />
</div>

   
</div>