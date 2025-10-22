<div class="space-y-6">
    <!-- Header de respuesta -->
    <div class="bg-gradient-to-r from-green-50 to-blue-50 border border-green-200 rounded-lg p-6">
        <div class="flex items-center space-x-3 mb-4">
            <div class="text-4xl">✅</div>
            <div>
                <h2 class="text-2xl font-bold text-green-800">Respuesta AJAX Recibida</h2>
                <p class="text-green-600">Datos procesados correctamente</p>
            </div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-4 text-sm">
            <div class="bg-white p-3 rounded border">
                <strong>Método:</strong> <span class="text-blue-600">{{ $resultado['metodo'] }}</span>
            </div>
            <div class="bg-white p-3 rounded border">
                <strong>Timestamp:</strong> <span class="text-gray-600">{{ $resultado['timestamp'] }}</span>
            </div>
            <div class="bg-white p-3 rounded border">
                <strong>CSRF Token:</strong> <span class="text-green-600">{{ $resultado['csrf_token'] ?? 'No disponible' }}</span>
            </div>
            <div class="bg-white p-3 rounded border">
                <strong>Estado:</strong> <span class="text-green-600">✅ Exitoso</span>
            </div>
        </div>
    </div>

    <!-- Datos recibidos -->
    <div class="bg-white border border-gray-200 rounded-lg p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">📋 Datos Recibidos</h3>
        
        @if(!empty($resultado['datos_recibidos']))
            <div class="bg-gray-50 rounded-lg p-4">
                <pre class="text-sm text-gray-700 overflow-x-auto">{{ json_encode($resultado['datos_recibidos'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <div class="text-4xl mb-2">📭</div>
                <p>No se recibieron datos</p>
            </div>
        @endif
    </div>

    <!-- Información técnica -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="text-xl font-bold text-blue-800 mb-4">🔧 Información Técnica</h3>
        
        <div class="grid md:grid-cols-2 gap-4 text-sm">
            <div>
                <h4 class="font-semibold text-blue-700 mb-2">Headers Enviados:</h4>
                <ul class="space-y-1 text-blue-600">
                    <li>• X-Requested-With: XMLHttpRequest</li>
                    <li>• X-CSRF-TOKEN: {{ request()->hasHeader('X-CSRF-TOKEN') ? 'Presente' : 'No presente' }}</li>
                    <li>• Accept: text/html,application/xhtml+xml</li>
                    <li>• Cache-Control: no-cache</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-semibold text-blue-700 mb-2">Detalles de la Petición:</h4>
                <ul class="space-y-1 text-blue-600">
                    <li>• Método: {{ request()->method() }}</li>
                    <li>• URL: {{ request()->fullUrl() }}</li>
                    <li>• IP: {{ request()->ip() }}</li>
                    <li>• User Agent: {{ Str::limit(request()->userAgent(), 50) }}</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Mensaje de confirmación -->
    <div class="text-center">
        <div class="bg-green-100 border border-green-300 rounded-lg p-4 inline-block">
            <p class="text-green-800 font-semibold">{{ $resultado['mensaje'] }}</p>
        </div>
    </div>
</div>
