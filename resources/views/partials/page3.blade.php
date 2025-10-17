<div class="space-y-6">
    <header>
        <h1 class="text-2xl font-bold text-gray-800">🚀 Consumo de API Externa</h1>
        <p class="text-gray-600">Ejemplo de DataTable consumiendo datos de la API de Rick and Morty</p>
    </header>

    <!-- Estadísticas de la API -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Personajes</p>
                    <p class="text-2xl font-semibold text-gray-900" id="total-characters">-</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Vivos</p>
                    <p class="text-2xl font-semibold text-gray-900" id="alive-characters">-</p>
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
                    <p class="text-sm font-medium text-gray-600">Muertos</p>
                    <p class="text-2xl font-semibold text-gray-900" id="dead-characters">-</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Especies</p>
                    <p class="text-2xl font-semibold text-gray-900" id="species-count">-</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table con API -->
    <div class="bg-white rounded-lg shadow-lg">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900 mb-2">📊 Personajes de Rick and Morty (API Externa)</h2>
            <p class="text-gray-600">Datos obtenidos desde la API pública de Rick and Morty</p>
        </div>
        
        <div class="p-6">
            <x-data-table
                :columns="$columns"
                api-url="https://rickandmortyapi.com/api/character"
                theme="success-green"
                search-placeholder="🔍 Buscar personajes..."
                empty-message="No se encontraron personajes"
                :default-per-page="10"
                header-class="bg-gradient-to-r from-green-500 to-green-600 text-white"
                row-class="hover:bg-green-50 transition w-full" />
        </div>
    </div>

    <!-- Documentación de la API -->
    <div class="mt-8 bg-green-50 border border-green-200 rounded-lg p-6">
        <h2 class="text-xl font-bold text-green-900 mb-4">📚 Documentación - Consumo de API Externa</h2>
        
        <div class="space-y-6">
            <!-- Cómo funciona -->
            <div>
                <h3 class="font-semibold text-green-800 mb-3">🔧 Cómo funciona este ejemplo:</h3>
                <ul class="list-disc list-inside text-green-700 space-y-1">
                    <li><strong>API Externa:</strong> Rick and Morty API (https://rickandmortyapi.com)</li>
                    <li><strong>Fetch API:</strong> JavaScript nativo para peticiones HTTP</li>
                    <li><strong>Desacoplado:</strong> No depende del backend Laravel</li>
                    <li><strong>Reutilizable:</strong> Funciona en cualquier framework</li>
                    <li><strong>Renderizadores:</strong> Estados con colores y objetos anidados</li>
                </ul>
            </div>

            <!-- Código de ejemplo -->
            <div>
                <h3 class="font-semibold text-green-800 mb-3">💻 Código de ejemplo:</h3>
                <div class="bg-gray-900 text-green-400 p-4 rounded-lg text-sm font-mono overflow-x-auto">
                    <div class="mb-2 text-yellow-400">// En la Vista (Solo configuración)</div>
                    <div>&lt;x-data-table</div>
                    <div class="ml-4">:columns="$columns"</div>
                    <div class="ml-4">api-url="https://rickandmortyapi.com/api/character"</div>
                    <div class="ml-4">theme="success-green"</div>
                    <div>/&gt;</div>
                    <div class="mt-2 mb-2 text-yellow-400">// El componente automáticamente:</div>
                    <div>// 1. Hace fetch() a la API</div>
                    <div>// 2. Procesa el JSON</div>
                    <div>// 3. Aplica renderizadores</div>
                    <div>// 4. Maneja errores</div>
                </div>
            </div>

            <!-- Características -->
            <div>
                <h3 class="font-semibold text-green-800 mb-3">💡 Características implementadas:</h3>
                <ul class="list-disc list-inside text-green-700 space-y-1">
                    <li>Consumo de API REST externa</li>
                    <li>Manejo de errores con fallback</li>
                    <li>Formateo de estados con colores</li>
                    <li>Imágenes con fallback automático</li>
                    <li>Búsqueda en campos anidados (origin.name)</li>
                    <li>Estadísticas en tiempo real</li>
                </ul>
            </div>

            <!-- API Info -->
            <div>
                <h3 class="font-semibold text-green-800 mb-3">🌐 Información de la API:</h3>
                <div class="bg-white border border-green-200 rounded-lg p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <strong class="text-green-800">URL:</strong> 
                            <span class="text-green-700">https://rickandmortyapi.com/api/character</span>
                        </div>
                        <div>
                            <strong class="text-green-800">Método:</strong> 
                            <span class="text-green-700">GET</span>
                        </div>
                        <div>
                            <strong class="text-green-800">Formato:</strong> 
                            <span class="text-green-700">JSON</span>
                        </div>
                        <div>
                            <strong class="text-green-800">Autenticación:</strong> 
                            <span class="text-green-700">No requerida</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Próximos pasos -->
            <div>
                <h3 class="font-semibold text-green-800 mb-3">🚀 Próximos pasos:</h3>
                <ul class="list-disc list-inside text-green-700 space-y-1">
                    <li>Implementar cache con Redis</li>
                    <li>Agregar paginación de la API</li>
                    <li>Crear filtros por especie/estado</li>
                    <li>Agregar más APIs (Star Wars, Pokemon, etc.)</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// Actualizar estadísticas cuando se carguen los datos
document.addEventListener('DOMContentLoaded', function() {
    // Escuchar cuando el data-table termine de cargar
    document.addEventListener('data-table-loaded', function(event) {
        const data = event.detail.data;
        if (data && data.length > 0) {
            updateStatistics(data);
        }
    });
});

function updateStatistics(characters) {
    // Total de personajes
    document.getElementById('total-characters').textContent = characters.length;
    
    // Personajes vivos
    const alive = characters.filter(char => char.status === 'Alive').length;
    document.getElementById('alive-characters').textContent = alive;
    
    // Personajes muertos
    const dead = characters.filter(char => char.status === 'Dead').length;
    document.getElementById('dead-characters').textContent = dead;
    
    // Especies únicas
    const species = [...new Set(characters.map(char => char.species))].length;
    document.getElementById('species-count').textContent = species;
}
</script>
