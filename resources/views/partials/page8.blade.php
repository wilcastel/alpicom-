<div class="space-y-6" x-data="formulariosAjaxAnidado()">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-50 to-pink-50 border border-purple-200 rounded-lg p-6">
        <div class="flex items-center space-x-3 mb-4">
            <div class="text-4xl">🔄</div>
            <div>
                <h1 class="text-3xl font-bold text-purple-800">AJAX Anidado</h1>
                <p class="text-purple-600">Formularios AJAX dentro de navegación AJAX</p>
            </div>
        </div>
    </div>

    <!-- Documentación -->
    <div class="mb-8 bg-white border border-gray-200 rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">📚 Estrategias para AJAX Anidado</h2>
        
        <div class="space-y-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-700 mb-3">🎯 ¿Qué es AJAX Anidado?</h3>
                <p class="text-gray-600 mb-4">
                    Cuando ya tienes un sistema de navegación AJAX y dentro de esas páginas necesitas formularios que también usen AJAX. 
                    Es un patrón común en aplicaciones SPA (Single Page Applications).
                </p>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-gray-700 mb-3">🔧 Enfoques Disponibles:</h3>
                <ul class="list-disc list-inside text-gray-600 space-y-2">
                    <li><strong>Contenedores Específicos:</strong> Cada formulario tiene su propio contenedor de resultados</li>
                    <li><strong>Eventos Personalizados:</strong> Los formularios disparan eventos que la página escucha</li>
                    <li><strong>Store Alpine.js Compartido:</strong> Estado global compartido entre componentes</li>
                    <li><strong>Callbacks Personalizados:</strong> Funciones específicas para manejar respuestas</li>
                </ul>
            </div>

            <div class="bg-blue-50 p-4 rounded-lg">
                <h4 class="font-semibold text-blue-800 mb-2">💡 Enfoque Implementado:</h4>
                <p class="text-sm text-blue-700">
                    <strong>Contenedores Específicos</strong> - Cada formulario tiene su propio div de resultados, 
                    permitiendo múltiples formularios independientes en la misma página.
                </p>
            </div>
        </div>
    </div>

    <!-- Formularios de Ejemplo -->
    <div class="grid md:grid-cols-2 gap-8">
        
        <!-- Formulario GET -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">📤 Formulario GET</h3>
            <p class="text-gray-600 mb-4">Envía datos como parámetros en la URL</p>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Usuario ID</label>
                    <input type="text" x-model="formularioGet.usuario_id" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Ej: 123">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Filtro</label>
                    <input type="text" x-model="formularioGet.filtro" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Ej: activos">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tema</label>
                    <input type="text" x-model="formularioGet.tema" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Ej: azul">
                </div>
                <button @click="enviarFormularioGet()" 
                        :disabled="cargandoGet"
                        class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed transition">
                    <span x-show="!cargandoGet">📤 Enviar con GET</span>
                    <span x-show="cargandoGet">⏳ Enviando...</span>
                </button>
            </div>
            
            <!-- Resultado GET -->
            <div id="resultado-get" class="mt-4"></div>
        </div>

        <!-- Formulario POST -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">📥 Formulario POST</h3>
            <p class="text-gray-600 mb-4">Envía datos en el cuerpo de la petición</p>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                    <input type="text" x-model="formularioPost.nombre" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Ej: Juan Pérez">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" x-model="formularioPost.email" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Ej: juan@ejemplo.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Categoría</label>
                    <select x-model="formularioPost.categoria" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="usuario">Usuario</option>
                        <option value="admin">Administrador</option>
                        <option value="moderador">Moderador</option>
                    </select>
                </div>
                <button @click="enviarFormularioPost()" 
                        :disabled="cargandoPost"
                        class="w-full bg-purple-600 text-white py-2 px-4 rounded-md hover:bg-purple-700 disabled:opacity-50 disabled:cursor-not-allowed transition">
                    <span x-show="!cargandoPost">📥 Enviar con POST</span>
                    <span x-show="cargandoPost">⏳ Enviando...</span>
                </button>
            </div>
            
            <!-- Resultado POST -->
            <div id="resultado-post" class="mt-4"></div>
        </div>
    </div>

    <!-- Formulario Interactivo -->
    <div class="bg-white border border-gray-200 rounded-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-semibold text-gray-800">🎨 Formulario Interactivo</h3>
            <button @click="mostrarFormulario = !mostrarFormulario" 
                    class="px-4 py-2 bg-teal-600 text-white rounded-md hover:bg-teal-700 transition">
                <span x-show="!mostrarFormulario">👁️ Mostrar Formulario</span>
                <span x-show="mostrarFormulario">🙈 Ocultar Formulario</span>
            </button>
        </div>
        
        <div x-show="mostrarFormulario" class="space-y-4">
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nombre Completo</label>
                    <input type="text" x-model="formularioInteractivo.nombre" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Tu nombre completo">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" x-model="formularioInteractivo.email" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="tu@email.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Teléfono</label>
                    <input type="tel" x-model="formularioInteractivo.telefono" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="+1 234 567 8900">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Categoría</label>
                    <select x-model="formularioInteractivo.categoria" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Seleccionar...</option>
                        <option value="cliente">Cliente</option>
                        <option value="empleado">Empleado</option>
                        <option value="proveedor">Proveedor</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Comentarios</label>
                <textarea x-model="formularioInteractivo.comentarios" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Escribe tus comentarios aquí..."></textarea>
            </div>
            <div class="flex space-x-4">
                <button @click="enviarFormularioInteractivo()" 
                        :disabled="cargandoInteractivo"
                        class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition">
                    <span x-show="!cargandoInteractivo">🚀 Enviar Formulario</span>
                    <span x-show="cargandoInteractivo">⏳ Enviando...</span>
                </button>
                <button @click="limpiarFormularioInteractivo()" 
                        class="bg-gray-600 text-white py-2 px-6 rounded-md hover:bg-gray-700 transition">
                    🗑️ Limpiar
                </button>
            </div>
        </div>
        
        <!-- Resultado Interactivo -->
        <div id="resultado-interactivo" class="mt-4"></div>
    </div>

    <!-- Documentación Completa -->
    <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-200 rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">📚 Documentación Completa: AJAX Anidado</h3>
        
        <div class="space-y-6">
            <!-- ¿Qué es AJAX Anidado? -->
            <div>
                <h4 class="font-semibold text-gray-700 mb-2">🎯 ¿Qué es AJAX Anidado?</h4>
                <p class="text-sm text-gray-600 mb-3">
                    AJAX anidado ocurre cuando tienes un sistema de navegación AJAX (como el nuestro) y dentro de las páginas cargadas necesitas formularios que también usen AJAX. Es un patrón común en aplicaciones SPA (Single Page Applications).
                </p>
                <div class="bg-blue-50 p-3 rounded text-xs">
                    <strong>Ejemplo:</strong> Navegas a una página via AJAX → Dentro de esa página hay formularios → Los formularios envían datos via AJAX → Los resultados se muestran en contenedores específicos.
                </div>
            </div>

            <!-- Estrategias Disponibles -->
            <div>
                <h4 class="font-semibold text-gray-700 mb-2">🔧 Estrategias Disponibles:</h4>
                <div class="grid md:grid-cols-2 gap-4 text-sm">
                    <div class="bg-white p-3 rounded border">
                        <h5 class="font-semibold text-green-700 mb-1">✅ Contenedores Específicos</h5>
                        <p class="text-gray-600">Cada formulario tiene su propio div de resultados. <strong>Implementado aquí.</strong></p>
                    </div>
                    <div class="bg-white p-3 rounded border">
                        <h5 class="font-semibold text-blue-700 mb-1">📡 Eventos Personalizados</h5>
                        <p class="text-gray-600">Los formularios disparan eventos que la página escucha.</p>
                    </div>
                    <div class="bg-white p-3 rounded border">
                        <h5 class="font-semibold text-purple-700 mb-1">🗄️ Store Alpine.js</h5>
                        <p class="text-gray-600">Estado global compartido entre componentes.</p>
                    </div>
                    <div class="bg-white p-3 rounded border">
                        <h5 class="font-semibold text-orange-700 mb-1">🔄 Callbacks Personalizados</h5>
                        <p class="text-gray-600">Funciones específicas para manejar respuestas.</p>
                    </div>
                </div>
            </div>

            <!-- Implementación Paso a Paso -->
            <div>
                <h4 class="font-semibold text-gray-700 mb-2">🛠️ Implementación Paso a Paso:</h4>
                
                <div class="space-y-4 text-sm">
                    <!-- Paso 1 -->
                    <div class="bg-white p-3 rounded border">
                        <h5 class="font-semibold text-gray-700 mb-2">1. Crear Archivo JavaScript</h5>
                        <p class="text-gray-600 mb-2">Crear <code>resources/js/components/formularios-ajax-anidado.js</code>:</p>
                        <pre class="bg-gray-100 p-2 rounded text-xs overflow-x-auto"><code>window.formulariosAjaxAnidado = function() {
    return {
        cargandoGet: false,
        formularioGet: { usuario_id: '456' },
        
        async enviarFormularioGet() {
            this.cargandoGet = true;
            await loadAjaxContent('/ajax/formulario-get', 'resultado-get', { 
                params: this.formularioGet 
            });
            this.cargandoGet = false;
        }
    }
}</code></pre>
                    </div>

                    <!-- Paso 2 -->
                    <div class="bg-white p-3 rounded border">
                        <h5 class="font-semibold text-gray-700 mb-2">2. Importar en app.js</h5>
                        <pre class="bg-gray-100 p-2 rounded text-xs overflow-x-auto"><code>import './components/formularios-ajax-anidado.js';</code></pre>
                    </div>

                    <!-- Paso 3 -->
                    <div class="bg-white p-3 rounded border">
                        <h5 class="font-semibold text-gray-700 mb-2">3. Crear Rutas</h5>
                        <pre class="bg-gray-100 p-2 rounded text-xs overflow-x-auto"><code>// routes/web.php
Route::get('/ajax/page8', [HomeController::class, 'page8']);
Route::get('/ajax/formulario-get', [HomeController::class, 'formularioGet']);
Route::post('/ajax/formulario-post', [HomeController::class, 'formularioPost']);</code></pre>
                    </div>

                    <!-- Paso 4 -->
                    <div class="bg-white p-3 rounded border">
                        <h5 class="font-semibold text-gray-700 mb-2">4. Crear Vista con Contenedores</h5>
                        <pre class="bg-gray-100 p-2 rounded text-xs overflow-x-auto"><code>&lt;div x-data="formulariosAjaxAnidado()"&gt;
    &lt;!-- Formulario GET --&gt;
    &lt;button @click="enviarFormularioGet()"&gt;Enviar GET&lt;/button&gt;
    &lt;div id="resultado-get"&gt;&lt;/div&gt;
    
    &lt;!-- Formulario POST --&gt;
    &lt;button @click="enviarFormularioPost()"&gt;Enviar POST&lt;/button&gt;
    &lt;div id="resultado-post"&gt;&lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>

                    <!-- Paso 5 -->
                    <div class="bg-white p-3 rounded border">
                        <h5 class="font-semibold text-gray-700 mb-2">5. Crear Métodos en Controlador</h5>
                        <pre class="bg-gray-100 p-2 rounded text-xs overflow-x-auto"><code>public function formularioGet(Request $request) {
    $resultado = [
        'metodo' => 'GET',
        'datos_recibidos' => $request->all(),
        'timestamp' => now()->format('Y-m-d H:i:s')
    ];
    return view('partials.ajax-response', compact('resultado'));
}</code></pre>
                    </div>
                </div>
            </div>

            <!-- Casos de Uso -->
            <div>
                <h4 class="font-semibold text-gray-700 mb-2">🎯 Casos de Uso Comunes:</h4>
                <div class="grid md:grid-cols-2 gap-4 text-sm">
                    <div class="bg-white p-3 rounded border">
                        <h5 class="font-semibold text-green-700 mb-1">🔍 Filtros y Búsquedas</h5>
                        <p class="text-gray-600">Formularios GET para filtrar datos sin recargar la página.</p>
                    </div>
                    <div class="bg-white p-3 rounded border">
                        <h5 class="font-semibold text-blue-700 mb-1">📝 Formularios de Contacto</h5>
                        <p class="text-gray-600">Formularios POST para enviar mensajes o datos.</p>
                    </div>
                    <div class="bg-white p-3 rounded border">
                        <h5 class="font-semibold text-purple-700 mb-1">⚙️ Configuraciones</h5>
                        <p class="text-gray-600">Formularios para cambiar configuraciones de usuario.</p>
                    </div>
                    <div class="bg-white p-3 rounded border">
                        <h5 class="font-semibold text-orange-700 mb-1">💬 Comentarios</h5>
                        <p class="text-gray-600">Sistemas de comentarios que se actualizan dinámicamente.</p>
                    </div>
                </div>
            </div>

            <!-- Mejores Prácticas -->
            <div>
                <h4 class="font-semibold text-gray-700 mb-2">⭐ Mejores Prácticas:</h4>
                <ul class="list-disc list-inside text-sm text-gray-600 space-y-1">
                    <li><strong>Contenedores únicos:</strong> Cada formulario debe tener su propio div de resultados</li>
                    <li><strong>Estados de carga:</strong> Mostrar indicadores visuales durante las peticiones</li>
                    <li><strong>Manejo de errores:</strong> Implementar try-catch para manejar errores de red</li>
                    <li><strong>CSRF Protection:</strong> Incluir tokens CSRF en todas las peticiones POST</li>
                    <li><strong>Validación:</strong> Validar datos tanto en frontend como backend</li>
                    <li><strong>Feedback visual:</strong> Mostrar mensajes de éxito/error al usuario</li>
                </ul>
            </div>

            <!-- Ejemplo Completo -->
            <div>
                <h4 class="font-semibold text-gray-700 mb-2">📋 Ejemplo Completo:</h4>
                <div class="bg-gray-100 p-3 rounded text-xs overflow-x-auto">
                    <pre><code>// 1. JavaScript (formularios-ajax-anidado.js)
window.miFormulario = function() {
    return {
        datos: { nombre: '', email: '' },
        cargando: false,
        
        async enviar() {
            this.cargando = true;
            await loadAjaxContent('/ajax/mi-formulario', 'resultado', {
                method: 'POST',
                data: this.datos
            });
            this.cargando = false;
        }
    }
}

// 2. Vista (mi-pagina.blade.php)
&lt;div x-data="miFormulario()"&gt;
    &lt;input x-model="datos.nombre" placeholder="Nombre"&gt;
    &lt;input x-model="datos.email" placeholder="Email"&gt;
    &lt;button @click="enviar()" :disabled="cargando"&gt;
        &lt;span x-show="!cargando"&gt;Enviar&lt;/span&gt;
        &lt;span x-show="cargando"&gt;Enviando...&lt;/span&gt;
    &lt;/button&gt;
    &lt;div id="resultado"&gt;&lt;/div&gt;
&lt;/div&gt;

// 3. Ruta (web.php)
Route::post('/ajax/mi-formulario', [Controller::class, 'miFormulario']);

// 4. Controlador
public function miFormulario(Request $request) {
    $resultado = ['datos' => $request->all(), 'timestamp' => now()];
    return view('partials.ajax-response', compact('resultado'));
}</code></pre>
                </div>
            </div>
        </div>
    </div>
</div>

