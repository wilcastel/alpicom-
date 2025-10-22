  <header class="bg-white border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="shrink-0">
                        <h1 class="text-xl font-bold text-gray-900">📚 Ajax Avanzado</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                   
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">
                🚀 Ejemplo AJAX Avanzado
            </h1>
            <p class="text-lg text-gray-600">Demostración completa: GET, POST y Formularios Interactivos</p>
        </header>

        <!-- Documentación -->
        <div class="mb-8 bg-white border border-gray-200 rounded-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">📚 Documentación del uso de Ajax Avanzado</h2>
            
            <div class="space-y-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">🎯 ¿Qué hace este ejemplo?</h3>
                    <p class="text-gray-600 mb-4">
                        Este ejemplo demuestra el uso avanzado de AJAX con Alpine.js, incluyendo peticiones GET, POST y formularios interactivos.
                    </p>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">🔧 Tipos de peticiones:</h3>
                    <div class="grid md:grid-cols-3 gap-4">
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-green-800 mb-2">📋 GET con parámetros</h4>
                            <p class="text-sm text-green-600">
                                Envía datos como parámetros en la URL. Útil para filtros y búsquedas.
                            </p>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-purple-800 mb-2">📨 POST con datos</h4>
                            <p class="text-sm text-purple-600">
                                Envía datos en el cuerpo de la petición. Ideal para crear o actualizar registros.
                            </p>
                        </div>
                        <div class="bg-teal-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-teal-800 mb-2">📝 Formulario completo</h4>
                            <p class="text-sm text-teal-600">
                                Formulario interactivo con validación y envío vía AJAX.
                            </p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">⚙️ Cómo usar cada ejemplo:</h3>
                    <div class="space-y-4">
                        <div class="border-l-4 border-green-500 pl-4">
                            <h4 class="font-semibold text-gray-800">1. Parámetros GET</h4>
                            <p class="text-gray-600 text-sm">
                                Completa los campos y haz clic en "Enviar con GET". Los datos se enviarán como parámetros en la URL.
                            </p>
                        </div>
                        <div class="border-l-4 border-purple-500 pl-4">
                            <h4 class="font-semibold text-gray-800">2. Datos POST</h4>
                            <p class="text-gray-600 text-sm">
                                Completa los campos y haz clic en "Enviar con POST". Los datos se enviarán en el cuerpo de la petición.
                            </p>
                        </div>
                        <div class="border-l-4 border-teal-500 pl-4">
                            <h4 class="font-semibold text-gray-800">3. Formulario Interactivo</h4>
                            <p class="text-gray-600 text-sm">
                                Haz clic en "Mostrar Formulario", completa los campos y envía. El formulario se oculta automáticamente al enviar.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-blue-800 mb-2">💡 Funciones clave:</h4>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li><code>enviarConGET()</code> - Envía petición GET con parámetros</li>
                        <li><code>enviarConPOST()</code> - Envía petición POST con datos</li>
                        <li><code>enviarFormulario()</code> - Procesa formulario completo</li>
                        <li><code>limpiarTodo()</code> - Resetea todos los campos</li>
                    </ul>
                </div>

                <div class="bg-yellow-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-yellow-800 mb-2">🔒 Seguridad CSRF:</h4>
                    <p class="text-sm text-yellow-700 mb-2">
                        Todas las peticiones POST incluyen automáticamente el token CSRF para proteger contra ataques de falsificación de solicitudes entre sitios.
                    </p>
                    <ul class="text-sm text-yellow-700 space-y-1">
                        <li>• Token CSRF se obtiene del meta tag</li>
                        <li>• Se incluye en headers: <code>X-CSRF-TOKEN</code></li>
                        <li>• Se agrega al FormData como <code>_token</code></li>
                        <li>• Laravel valida automáticamente el token</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="flex gap-8" x-data="ajaxAvanzado()">
            <!-- Sidebar con ejemplos -->
            <nav class="w-80 bg-white rounded-lg shadow-lg p-6 h-fit">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">🧪 Ejemplos AJAX</h2>
                
                <!-- Ejemplo 1: Parámetros GET -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">📋 Parámetros GET</h3>
                    <div class="space-y-2">
                        <input 
                            x-model="parametros.usuario_id" 
                            placeholder="Usuario ID" 
                            class="w-full p-2 border rounded text-sm"
                        >
                        <input 
                            x-model="parametros.filtro" 
                            placeholder="Filtro" 
                            class="w-full p-2 border rounded text-sm"
                        >
                        <input 
                            x-model="parametros.tema" 
                            placeholder="Tema" 
                            class="w-full p-2 border rounded text-sm"
                        >
                        <button 
                            @click="enviarConGET()"
                            class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm transition"
                        >
                            📤 Enviar con GET
                        </button>
                    </div>
                </div>

                <!-- Ejemplo 2: Datos POST -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">📨 Datos POST</h3>
                    <div class="space-y-2">
                        <input 
                            x-model="datosPost.nombre" 
                            placeholder="Nombre" 
                            class="w-full p-2 border rounded text-sm"
                        >
                        <input 
                            x-model="datosPost.email" 
                            placeholder="Email" 
                            class="w-full p-2 border rounded text-sm"
                        >
                        <select x-model="datosPost.categoria" class="w-full p-2 border rounded text-sm">
                            <option value="">Seleccionar categoría</option>
                            <option value="usuario">Usuario</option>
                            <option value="admin">Administrador</option>
                            <option value="moderador">Moderador</option>
                        </select>
                        <button 
                            @click="enviarConPOST()"
                            class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded text-sm transition"
                        >
                            📤 Enviar con POST
                        </button>
                    </div>
                </div>

                <!-- Ejemplo 3: Formulario Interactivo -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">📝 Formulario Interactivo</h3>
                    <button 
                        @click="mostrarFormulario = !mostrarFormulario"
                        class="w-full bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded text-sm transition"
                    >
                        <span x-text="mostrarFormulario ? 'Ocultar Formulario' : 'Mostrar Formulario'"></span>
                    </button>
                </div>

                <!-- Botón de limpiar -->
                <div class="pt-4 border-t">
                    <button 
                        @click="limpiarTodo()"
                        class="w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded text-sm transition"
                    >
                        🗑️ Limpiar Todo
                    </button>
                </div>
            </nav>

            <!-- Contenido Principal -->
            <main class="flex-1">
                <div class="bg-white rounded-lg shadow-lg p-8 min-h-96">
                    <!-- Indicador de carga -->
                    <div x-show="cargando" class="flex items-center justify-center p-8">
                        <div class="text-center">
                            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
                            <p class="text-gray-600">Cargando contenido...</p>
                        </div>
                    </div>

                    <!-- Contenido dinámico -->
                    <div x-show="!cargando" id="contenido-avanzado">
                        <div class="text-center py-16">
                            <div class="text-6xl mb-4">👆</div>
                            <h2 class="text-2xl font-semibold text-gray-700 mb-2">Selecciona un ejemplo</h2>
                            <p class="text-gray-600">Usa los controles del menú lateral para probar las diferentes funcionalidades AJAX</p>
                        </div>
                    </div>
                </div>

                <!-- Formulario Interactivo (dentro del scope de Alpine.js) -->
                <div x-show="mostrarFormulario" x-cloak class="mt-8">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold mb-4">📝 Formulario Interactivo Completo</h3>
                
                <form @submit.prevent="enviarFormulario()" class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre Completo</label>
                        <input 
                            x-model="formulario.nombre" 
                            type="text" 
                            required
                            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input 
                            x-model="formulario.email" 
                            type="email" 
                            required
                            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                        <input 
                            x-model="formulario.telefono" 
                            type="tel"
                            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Categoría</label>
                        <select x-model="formulario.categoria" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Seleccionar...</option>
                            <option value="cliente">Cliente</option>
                            <option value="proveedor">Proveedor</option>
                            <option value="empleado">Empleado</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Comentarios</label>
                        <textarea 
                            x-model="formulario.comentarios" 
                            rows="3"
                            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        ></textarea>
                    </div>
                    
                    <div class="md:col-span-2 flex gap-3">
                        <button 
                            type="submit"
                            @click="console.log('🔧 Botón formulario clickeado')"
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors"
                        >
                            📤 Enviar Formulario
                        </button>
                        <button 
                            type="button"
                            @click="mostrarFormulario = false"
                            class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition-colors"
                        >
                            Cerrar
                        </button>
                    </div>
                </form>
            </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        function ajaxAvanzado() {
            return {
                cargando: false,
                mostrarFormulario: false,
                parametros: { usuario_id: '123', filtro: 'activos', tema: 'azul' },
                datosPost: { nombre: 'Juan Pérez', email: 'juan@ejemplo.com', categoria: 'usuario' },
                formulario: { nombre: '', email: '', telefono: '', categoria: '', comentarios: '' },
                
                async enviarConGET() {
                    this.cargando = true;
                    await loadAjaxContent('/ajax/page1', 'contenido-avanzado', { showLoading: false, params: this.parametros });
                    this.cargando = false;
                },
                
                async enviarConPOST() {
                    this.cargando = true;
                    await loadAjaxContent('/ajax/page1', 'contenido-avanzado', { showLoading: false, method: 'POST', data: this.datosPost });
                    this.cargando = false;
                },
                
                async enviarFormulario() {
                    this.cargando = true;
                    await loadAjaxContent('/ajax/page1', 'contenido-avanzado', { 
                        showLoading: false, 
                        method: 'POST', 
                        data: this.formulario,
                        onSuccess: () => this.mostrarFormulario = false
                    });
                    this.cargando = false;
                },
                
                limpiarTodo() {
                    this.parametros = { usuario_id: '', filtro: '', tema: '' };
                    this.datosPost = { nombre: '', email: '', categoria: '' };
                    this.formulario = { nombre: '', email: '', telefono: '', categoria: '', comentarios: '' };
                    this.mostrarFormulario = false;
                    document.getElementById('contenido-avanzado').innerHTML = `
                        <div class="text-center py-16">
                            <div class="text-6xl mb-4">🧹</div>
                            <h2 class="text-2xl font-semibold text-gray-700 mb-2">Todo limpiado</h2>
                            <p class="text-gray-600">Los datos han sido restablecidos. Prueba los ejemplos nuevamente.</p>
                            <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                                <h3 class="font-semibold text-blue-800 mb-2">💡 Tip:</h3>
                                <p class="text-sm text-blue-700">
                                    Usa los controles del menú lateral para probar diferentes tipos de peticiones AJAX. 
                                    Cada ejemplo mostrará cómo se envían y reciben los datos.
                                </p>
                            </div>
                        </div>
                    `;
                }
            }
        }
    </script>