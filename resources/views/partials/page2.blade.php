<!-- Dashboard Section -->
<div x-show="activeSection === 'page2'" class="space-y-6">
    <header>
        <h1 class="text-2xl font-bold text-gray-800">Datatables con API, Eloquent</h1>
        <p class="text-gray-600">Ejejmpl de DataTable consumiendo datos de eloquent ORM</p>
    </header>
    <!-- Estadísticas rápidas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Productos</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $productos->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Activos</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $productos->where('estado', 'activo')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Agotados</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $productos->where('estado', 'agotado')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Valor Total</p>
                    <p class="text-2xl font-semibold text-gray-900">${{ number_format($productos->sum('precio'), 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table con Eloquent -->
    <div class="bg-white rounded-lg shadow-lg">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900 mb-2">📊 Tabla de Productos (Eloquent)</h2>
            <p class="text-gray-600">Datos cargados desde la base de datos usando Eloquent ORM</p>
        </div>
        
        <div class="p-6">
            <x-data-table
                :data="$productos"
                :columns="$productosColumns"
                theme="corporate-blue"
                search-placeholder="🔍 Buscar productos..."
                empty-message="No se encontraron productos"
                :default-per-page="10"
                header-class="bg-gradient-to-r from-blue-500 to-blue-600 text-white"
                row-class="hover:bg-blue-50 transition w-full" />
        </div>
    </div>

    <!-- Documentación del ejemplo -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h2 class="text-xl font-bold text-blue-900 mb-4">📚 Documentación - Eloquent ORM</h2>
        
        <div class="space-y-6">
            <!-- Cómo funciona -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">🔧 Cómo funciona este ejemplo:</h3>
                <ul class="list-disc list-inside text-blue-700 space-y-1">
                    <li><strong>Modelo:</strong> Producto con relaciones y scopes</li>
                    <li><strong>Factory:</strong> Genera datos de prueba realistas</li>
                    <li><strong>Seeder:</strong> Llena la base de datos con 50+ productos</li>
                    <li><strong>Controller:</strong> Maneja la lógica y formatea datos</li>
                    <li><strong>Vista:</strong> Muestra el data-table con datos reales</li>
                </ul>
            </div>

            <!-- Características -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">💡 Características implementadas:</h3>
                <ul class="list-disc list-inside text-blue-700 space-y-1">
                    <li>Formateo automático de precios (currency)</li>
                    <li>Indicadores de stock con colores</li>
                    <li>Estados con badges de colores</li>
                    <li>Fechas formateadas</li>
                    <li>Búsqueda en múltiples campos</li>
                    <li>Ordenamiento por cualquier columna</li>
                </ul>
            </div>

            <!-- Código de ejemplo -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">💻 Código de ejemplo:</h3>
                <div class="bg-gray-900 text-green-400 p-4 rounded-lg text-sm font-mono overflow-x-auto">
                    <div class="mb-2 text-yellow-400">// En el Controller</div>
                    <div>$productos = Producto::orderBy('created_at', 'desc')->get();</div>
                    <div class="mt-2 mb-2 text-yellow-400">// En la Vista</div>
                    <div>&lt;x-data-table</div>
                    <div class="ml-4">:data="$productos"</div>
                    <div class="ml-4">:columns="$productosColumns"</div>
                    <div class="ml-4">theme="corporate-blue"</div>
                    <div>/&gt;</div>
                </div>
            </div>

            <!-- Modelo Eloquent -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">🗄️ Modelo Eloquent:</h3>
                <div class="bg-gray-900 text-green-400 p-4 rounded-lg text-sm font-mono overflow-x-auto">
                    <div class="text-yellow-400">class Producto extends Model</div>
                    <div>{</div>
                    <div class="ml-4 text-blue-400">use HasFactory;</div>
                    <div class="ml-4 text-gray-300">protected $fillable = [</div>
                    <div class="ml-8">'nombre', 'precio', 'stock', 'categoria'</div>
                    <div class="ml-4 text-gray-300">];</div>
                    <div class="ml-4 text-gray-300">// Scopes y Accessors...</div>
                    <div>}</div>
                </div>
            </div>

            <!-- Próximos pasos -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">🚀 Próximos pasos:</h3>
                <ul class="list-disc list-inside text-blue-700 space-y-1">
                    <li>Agregar filtros por categoría</li>
                    <li>Implementar edición inline</li>
                    <li>Agregar exportación a Excel/PDF</li>
                    <li>Implementar paginación del servidor</li>
                </ul>
            </div>
        </div>
    </div>
   
</div>