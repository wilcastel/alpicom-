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

        <div class="mb-6">
            <h3 class="text-lg font-semibold text-blue-800 mb-3">🏗️ Arquitectura del Sistema</h3>
            <div class="space-y-4">
                <div class="bg-white p-4 rounded border">
                    <h4 class="font-semibold text-gray-800 mb-2">1. Ubicación del Modal</h4>
                    <p class="text-sm text-gray-600 mb-2">El modal se encuentra en el layout principal:</p>
                    <div class="bg-gray-900 text-green-400 p-3 rounded text-xs font-mono">
                        <div>// En resources/views/layouts/app.blade.php</div>
                        <div>&lt;x-modal id="dynamic-modal" /&gt;</div>
                    </div>
                </div>

                <div class="bg-white p-4 rounded border">
                    <h4 class="font-semibold text-gray-800 mb-2">2. Componente Blade</h4>
                    <p class="text-sm text-gray-600 mb-2">El componente modal está en:</p>
                    <div class="bg-gray-900 text-green-400 p-3 rounded text-xs font-mono">
                        <div>resources/views/components/modal.blade.php</div>
                    </div>
                </div>

                <div class="bg-white p-4 rounded border">
                    <h4 class="font-semibold text-gray-800 mb-2">3. JavaScript Alpine.js</h4>
                    <p class="text-sm text-gray-600 mb-2">La lógica está en:</p>
                    <div class="bg-gray-900 text-green-400 p-3 rounded text-xs font-mono">
                        <div>resources/js/components/Modal.js</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-semibold text-blue-800 mb-3">⚙️ Personalización</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="bg-white p-4 rounded border">
                    <h4 class="font-semibold text-gray-800 mb-2">Tamaños</h4>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li><code class="bg-gray-100 px-2 py-1 rounded">sm</code> - Pequeño (max-w-md)</li>
                        <li><code class="bg-gray-100 px-2 py-1 rounded">md</code> - Mediano (max-w-lg)</li>
                        <li><code class="bg-gray-100 px-2 py-1 rounded">lg</code> - Grande (max-w-2xl)</li>
                        <li><code class="bg-gray-100 px-2 py-1 rounded">xl</code> - Extra grande (max-w-4xl)</li>
                        <li><code class="bg-gray-100 px-2 py-1 rounded">full</code> - Pantalla completa</li>
                    </ul>
                </div>

                <div class="bg-white p-4 rounded border">
                    <h4 class="font-semibold text-gray-800 mb-2">Animaciones</h4>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li><code class="bg-gray-100 px-2 py-1 rounded">fade</code> - Desvanecimiento</li>
                        <li><code class="bg-gray-100 px-2 py-1 rounded">slide</code> - Deslizamiento</li>
                        <li><code class="bg-gray-100 px-2 py-1 rounded">scale</code> - Escalado</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-semibold text-blue-800 mb-3">🎨 Personalización de UI</h3>
            <div class="bg-white p-4 rounded border">
                <p class="text-sm text-gray-600 mb-3">Puedes personalizar colores, estilos y comportamiento:</p>
                <div class="bg-gray-900 text-green-400 p-3 rounded text-xs font-mono">
                    <div>&lt;x-modal </div>
                    <div class="ml-4">id="mi-modal"</div>
                    <div class="ml-4">size="lg"</div>
                    <div class="ml-4">animation="slide"</div>
                    <div class="ml-4">header-class="bg-red-500 text-white"</div>
                    <div class="ml-4">body-class="p-8"</div>
                    <div class="ml-4">footer-class="bg-gray-100"</div>
                    <div class="ml-4">closable="true"</div>
                    <div class="ml-4">backdrop="true"</div>
                    <div class="ml-4">persistent="false"</div>
                    <div class="ml-4">close-on-escape="true"</div>
                    <div>&gt;</div>
                </div>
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
                <button 
                    @click="openModal('dynamic-modal', {
                        type: 'info',
                        title: 'Información Importante',
                        message: 'Este es un modal informativo que muestra detalles adicionales sobre el sistema.'
                    })"
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                    Abrir Modal Info
                </button>
            </div>

            <!-- Modal de Éxito -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-2">✅ Modal de Éxito</h4>
                <p class="text-sm text-gray-600 mb-3">Confirma que una acción se completó correctamente.</p>
                <button 
                    @click="openModal('dynamic-modal', {
                        type: 'success',
                        title: '¡Operación Exitosa!',
                        message: 'Los datos se han guardado correctamente en la base de datos.'
                    })"
                    class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition">
                    Abrir Modal Éxito
                </button>
            </div>

            <!-- Modal de Advertencia -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-2">⚠️ Modal de Advertencia</h4>
                <p class="text-sm text-gray-600 mb-3">Alerta al usuario sobre algo importante.</p>
                <button 
                    @click="openModal('dynamic-modal', {
                        type: 'warning',
                        title: 'Advertencia',
                        message: 'Esta acción no se puede deshacer. ¿Estás seguro de continuar?'
                    })"
                    class="w-full bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition">
                    Abrir Modal Advertencia
                </button>
            </div>

            <!-- Modal de Error -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-2">❌ Modal de Error</h4>
                <p class="text-sm text-gray-600 mb-3">Muestra errores o problemas del sistema.</p>
                <button 
                    @click="openModal('dynamic-modal', {
                        type: 'error',
                        title: 'Error del Sistema',
                        message: 'Ha ocurrido un error inesperado. Por favor, inténtalo de nuevo más tarde.'
                    })"
                    class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                    Abrir Modal Error
                </button>
            </div>

            <!-- Modal de Confirmación -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-2">❓ Modal de Confirmación</h4>
                <p class="text-sm text-gray-600 mb-3">Solicita confirmación del usuario.</p>
                <button 
                    @click="openModal('dynamic-modal', {
                        type: 'confirm',
                        title: 'Confirmar Acción',
                        message: '¿Estás seguro de que quieres eliminar este elemento? Esta acción no se puede deshacer.'
                    })"
                    class="w-full bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg transition">
                    Abrir Modal Confirmación
                </button>
            </div>

            <!-- Modal Personalizado -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-2">🎨 Modal Personalizado</h4>
                <p class="text-sm text-gray-600 mb-3">Modal con contenido HTML personalizado.</p>
                <button 
                    @click="openModal('dynamic-modal', {
                        type: 'custom',
                        title: 'Modal Personalizado',
                        message: '<div class=&quot;space-y-4&quot;><p>Este modal contiene contenido HTML personalizado.</p><div class=&quot;bg-blue-50 p-4 rounded-lg&quot;><h4 class=&quot;font-semibold text-blue-800&quot;>Características:</h4><ul class=&quot;list-disc list-inside text-blue-700 mt-2&quot;><li>Contenido HTML</li><li>Estilos personalizados</li><li>Interactividad completa</li></ul></div></div>'
                    })"
                    class="w-full bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg transition">
                    Abrir Modal Personalizado
                </button>
            </div>
        </div>
    </div>

    <!-- Código de Ejemplo -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">💻 Código de Ejemplo</h3>
        
        <div class="space-y-4">
            <!-- Ejemplo 1: Abrir modal básico -->
            <div>
                <h4 class="font-semibold text-gray-700 mb-2">1. Abrir modal básico</h4>
                <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm overflow-x-auto">
                    <div class="text-yellow-400 mb-2">// Desde Alpine.js</div>
                    <div>@click="openModal('dynamic-modal', {</div>
                    <div class="ml-4">type: 'info',</div>
                    <div class="ml-4">title: 'Título del Modal',</div>
                    <div class="ml-4">message: 'Mensaje del modal'</div>
                    <div>})"</div>
                </div>
            </div>

            <!-- Ejemplo 2: Modal con HTML personalizado -->
            <div>
                <h4 class="font-semibold text-gray-700 mb-2">2. Modal con HTML personalizado</h4>
                <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm overflow-x-auto">
                    <div class="text-yellow-400 mb-2">// Contenido HTML en el mensaje</div>
                    <div>@click="openModal('dynamic-modal', {</div>
                    <div class="ml-4">type: 'custom',</div>
                    <div class="ml-4">title: 'Modal Personalizado',</div>
                    <div class="ml-4">message: '&lt;div class=\"space-y-4\"&gt;...&lt;/div&gt;'</div>
                    <div>})"</div>
                </div>
            </div>

            <!-- Ejemplo 3: Desde JavaScript vanilla -->
            <div>
                <h4 class="font-semibold text-gray-700 mb-2">3. Desde JavaScript vanilla</h4>
                <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm overflow-x-auto">
                    <div class="text-yellow-400 mb-2">// Función global</div>
                    <div>window.openModal('dynamic-modal', {</div>
                    <div class="ml-4">type: 'success',</div>
                    <div class="ml-4">title: '¡Éxito!',</div>
                    <div class="ml-4">message: 'Operación completada'</div>
                    <div>});</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tipos de Modal Disponibles -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">🎨 Tipos de Modal Disponibles</h3>
        
        <div class="grid md:grid-cols-2 gap-4">
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-2">📋 Tipos Predefinidos</h4>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li><code class="bg-gray-100 px-2 py-1 rounded">info</code> - Modal informativo (azul)</li>
                    <li><code class="bg-gray-100 px-2 py-1 rounded">success</code> - Modal de éxito (verde)</li>
                    <li><code class="bg-gray-100 px-2 py-1 rounded">warning</code> - Modal de advertencia (amarillo)</li>
                    <li><code class="bg-gray-100 px-2 py-1 rounded">error</code> - Modal de error (rojo)</li>
                    <li><code class="bg-gray-100 px-2 py-1 rounded">confirm</code> - Modal de confirmación (púrpura)</li>
                    <li><code class="bg-gray-100 px-2 py-1 rounded">custom</code> - Modal personalizado (gris)</li>
                </ul>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-2">⚙️ Características</h4>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>✅ Animaciones suaves</li>
                    <li>✅ Cierre con ESC</li>
                    <li>✅ Cierre con click fuera</li>
                    <li>✅ Contenido HTML dinámico</li>
                    <li>✅ Responsive design</li>
                    <li>✅ Accesibilidad completa</li>
                </ul>
            </div>
        </div>
    </div>
</div>
