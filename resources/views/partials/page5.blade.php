<div class="space-y-6">
    <header>
        <h1 class="text-2xl font-bold text-gray-800">🪟 Sistema de Modales</h1>
        <p class="text-gray-600">Los modales son una forma de mostrar contenido adicional en una ventana emergente. Se usan para mostrar información adicional o para realizar acciones.</p>
    </header>

    <!-- Documentación del Sistema de Modales -->
    <div class="mb-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h2 class="text-xl font-bold text-blue-900 mb-4">📚 Documentación - Sistema de Modales</h2>
        
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-blue-800 mb-3">💡 ¿Qué son los Modales?</h3>
            <p class="text-gray-700 mb-4">
                Los modales son ventanas emergentes que se superponen al contenido principal. 
                Son ideales para mostrar formularios, confirmaciones, detalles adicionales o cualquier contenido que requiera atención del usuario.
            </p>
            <div class="bg-white p-4 rounded border-l-4 border-blue-500">
                <p class="text-sm text-blue-700">
                    <strong>🎯 Objetivo:</strong> Proporcionar una experiencia de usuario fluida sin navegar a otras páginas.
                </p>
            </div>
        </div>
    </div>

    <!-- Ejemplos Prácticos -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">🚀 Ejemplos Prácticos</h3>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Modal Informativo -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-2">ℹ️ Modal Informativo</h4>
                <p class="text-sm text-gray-600 mb-3">Muestra información adicional al usuario.</p>
                <button class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                    Abrir Modal Info
                </button>
            </div>

            <!-- Modal de Éxito -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-2">✅ Modal de Éxito</h4>
                <p class="text-sm text-gray-600 mb-3">Confirma que una acción se completó correctamente.</p>
                <button class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition">
                    Abrir Modal Éxito
                </button>
            </div>

            <!-- Modal de Advertencia -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-2">⚠️ Modal de Advertencia</h4>
                <p class="text-sm text-gray-600 mb-3">Alerta al usuario sobre algo importante.</p>
                <button class="w-full bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition">
                    Abrir Modal Advertencia
                </button>
            </div>
        </div>
    </div>

    <!-- Código de Ejemplo -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">💻 Código de Ejemplo</h3>
        
        <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm overflow-x-auto">
            <div class="text-yellow-400 mb-2">// Abrir modal desde JavaScript/Alpine.js</div>
            <div>this.$dispatch('open-modal', {</div>
            <div class="ml-4">type: 'info',</div>
            <div class="ml-4">title: 'Título del Modal',</div>
            <div class="ml-4">message: 'Mensaje del modal'</div>
            <div>});</div>
        </div>
    </div>
</div>
