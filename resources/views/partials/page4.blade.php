<!-- Dashboard Section -->
<div x-show="activeSection === 'page4'" class="space-y-6">
    <header>
        <h1 class="text-2xl font-bold text-gray-800">🎨 Sistema de Renderizado Híbrido</h1>
        <p class="text-gray-600">Personaliza cómo se muestran los datos en las celdas de la tabla</p>
    </header>

    <!-- Documentación del Sistema de Renderizado -->
    <div class="mb-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h2 class="text-xl font-bold text-blue-900 mb-4">📚 Documentación - Sistema de Renderizado</h2>
        
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-blue-800 mb-3">💡 ¿Qué son los Renderizadores?</h3>
            <p class="text-gray-700 mb-4">
                Los renderizadores te permiten personalizar cómo se muestran los datos en cada celda de la tabla. 
                Puedes formatear precios, agregar badges de estado, crear botones de acción, y mucho más.
            </p>
            <div class="bg-white p-4 rounded border-l-4 border-blue-500">
                <p class="text-sm text-blue-700">
                    <strong>🎯 Objetivo:</strong> Hacer que los datos se vean profesionales y sean interactivos sin complicar el código.
                </p>
            </div>
        </div>

        <!-- Tipos de Renderizadores -->
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Renderizadores Predefinidos -->
            <div class="bg-white border border-green-200 rounded-lg p-6">
                <h4 class="text-lg font-semibold text-green-800 mb-4 flex items-center">
                    🚀 Renderizadores Predefinidos
                </h4>
                <p class="text-gray-600 mb-4">
                    Renderizadores listos para usar, optimizados y probados.
                </p>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        <code class="bg-gray-100 px-2 py-1 rounded">price</code> - Formato de precio (por defecto: $)
                    </div>
                    <div class="flex items-center">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        <code class="bg-gray-100 px-2 py-1 rounded">currency</code> - Alias de precio (por defecto: $)
                    </div>
                    <div class="flex items-center">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        <code class="bg-gray-100 px-2 py-1 rounded">statusBadge</code> - Badge de estado con colores
                    </div>
                    <div class="flex items-center">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        <code class="bg-gray-100 px-2 py-1 rounded">priorityBadge</code> - Badge de prioridad
                    </div>
                    <div class="flex items-center">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        <code class="bg-gray-100 px-2 py-1 rounded">date</code> - Formato de fecha
                    </div>
                    <div class="flex items-center">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        <code class="bg-gray-100 px-2 py-1 rounded">actions</code> - Botones de acción
                    </div>
                </div>
            </div>

            <!-- Renderizadores Personalizados -->
            <div class="bg-white border border-purple-200 rounded-lg p-6">
                <h4 class="text-lg font-semibold text-purple-800 mb-4 flex items-center">
                    🎨 Renderizadores Personalizados
                </h4>
                <p class="text-gray-600 mb-4">
                    Crea tu propia lógica de renderizado con JavaScript.
                </p>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center">
                        <span class="w-2 h-2 bg-purple-500 rounded-full mr-2"></span>
                        <code class="bg-gray-100 px-2 py-1 rounded">row => ...</code> - Arrow functions
                    </div>
                    <div class="flex items-center">
                        <span class="w-2 h-2 bg-purple-500 rounded-full mr-2"></span>
                        <code class="bg-gray-100 px-2 py-1 rounded">customFunction</code> - Funciones globales
                    </div>
                    <div class="flex items-center">
                        <span class="w-2 h-2 bg-purple-500 rounded-full mr-2"></span>
                        <code class="bg-gray-100 px-2 py-1 rounded">HTML personalizado</code> - Botones, badges, etc.
                    </div>
                </div>
            </div>
        </div>

        <!-- Ejemplos Prácticos -->
        <div class="bg-white rounded-lg border border-gray-200 p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-6">📝 Ejemplos Prácticos</h3>
            
            <!-- Ejemplo 1: Precio -->
            <div class="mb-8">
                <h4 class="text-lg font-semibold text-gray-700 mb-3">💰 Formatear Precios</h4>
                <div class="grid  gap-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Renderizador Predefinido (dólar por defecto):</p>
                        <div class="rounded-lg overflow-hidden shadow-lg">
                            <div class="bg-gray-800 px-4 py-2 flex items-center">
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-300 text-sm ml-4">💻 PHP</span>
                            </div>
                            <pre class="bg-gray-900 text-gray-100 p-4 overflow-x-auto">
<code class="language-php">
[
    'key' => 'price',
    'label' => 'Precio',
    'render' => 'currency', // ✅ Por defecto muestra $
    'cellClass' => 'text-center'
]
</code>
                            </pre>
                        </div>  
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 mb-2">Euro con override del símbolo:</p>
                        <div class="rounded-lg overflow-hidden shadow-lg">
                            <div class="bg-gray-800 px-4 py-2 flex items-center">
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-300 text-sm ml-4">💻 PHP</span>
                            </div>
                            <pre class="bg-gray-900 text-gray-100 p-4 overflow-x-auto">
<code class="language-php">
[
    'key' => 'price',
    'label' => 'Precio',
    'render' => 'price',
    'symbol' => '€', // 👈 override por columna
    'cellClass' => 'text-center'
]
</code>
                            </pre>
                        </div>
                    </div>
                <div class="mt-4 bg-blue-50 p-3 rounded">
                    <p class="text-sm text-blue-700">
                        <strong>Resultado:</strong> $29.99, $49.99 (por defecto) • €29.99 (override)
                    </p>
                </div>


                     <div>
                        <p class="text-sm text-gray-600 mb-2">Arrow function (IGV 18%):</p>
                        <div class="rounded-lg overflow-hidden shadow-lg">
                            <div class="bg-gray-800 px-4 py-2 flex items-center">
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-300 text-sm ml-4">💻 PHP</span>
                            </div>
                            <pre class="bg-gray-900 text-gray-100 p-4 overflow-x-auto" x-ignore>
                                <code class="language-php">
[
  'key' => 'price_with_tax',
  'label' => 'Precio + IGV',
  'render' => 'row => { const v = Number(row.price||0); return `$` + (v*1.18).toFixed(2) }',
  'cellClass' => 'text-right'
]
                                </code>
                            </pre>
                        </div>  
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 mb-2">Función global nombrada (ARS):</p>
                        <div class="rounded-lg overflow-hidden shadow-lg">
                            <div class="bg-gray-800 px-4 py-2 flex items-center">
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-300 text-sm ml-4">💻 PHP</span>
                            </div>
                            <pre class="bg-gray-900 text-gray-100 p-4 overflow-x-auto" x-ignore>
                                <code class="language-php">
[
  'key' => 'price',
  'label' => 'Precio ARS',
  'render' => 'formatARS'
]

/* en js */
<script>
window.formatARS = (row) => {
  const v = Number(row.price||0);
  return 'AR$ ' + v.toLocaleString('es-AR', { minimumFractionDigits: 2 });
};
</script>
                                </code>
                            </pre>
                        </div>  
                    </div>




                    <div>
                        <p class="text-sm text-gray-600 mb-2">HTML personalizado (botones + modales):</p>
                        <div class="rounded-lg overflow-hidden shadow-lg">
                            <div class="bg-gray-800 px-4 py-2 flex items-center">
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-300 text-sm ml-4">💻 PHP</span>
                            </div>
                            <pre class="bg-gray-900 text-gray-100 p-4 overflow-x-auto" x-ignore>
                                <code class="js">
[
  'key' => 'actions',
  'label' => 'Acciones',
  'render' => 'row => `
      <div class="flex items-center gap-2 justify-center">
        <button class="px-2 py-1 rounded text-xs bg-blue-500 hover:bg-blue-600 text-white" onclick="window.openModal ? window.openModal('view-' + row.id) : null">👁️</button>
        <button class="px-2 py-1 rounded text-xs bg-amber-500 hover:bg-amber-600 text-white" onclick="window.openModal ? window.openModal('edit-' + row.id) : null">✏️</button>
        <button class="px-2 py-1 rounded text-xs bg-rose-500 hover:bg-rose-600 text-white" onclick="confirm('¿Eliminar?') && (window.deleteItem ? window.deleteItem(row.id) : null)">🗑️</button>
      </div>
  `',
  'cellClass' => 'text-center'
]
                                </code>
                            </pre>
                        </div>  
                    </div>







                    <div>

                </div>


            </div>

            <!-- Ejemplo 4: Personalizaciones avanzadas -->
            <div class="mb-8">
                <h4 class="text-lg font-semibold text-gray-700 mb-3">🧩 Personalizaciones avanzadas</h4>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Símbolo y separador local (S/ con miles):</p>
                        <div class="rounded-lg overflow-hidden shadow-lg">
                            <div class="bg-gray-800 px-4 py-2 flex items-center">
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-300 text-sm ml-4">💻 PHP</span>
                            </div>
                            <pre class="bg-gray-900 text-gray-100 p-4 overflow-x-auto" x-ignore><code class="language-php">[
    'key' => 'price',
    'label' => 'Precio',
    'render' => 'row => "S/" + Number(row.price ?? 0).toLocaleString("es-PE", { minimumFractionDigits: 2 })',
    'cellClass' => 'text-right'
]</code></pre>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Clases condicionales (verde si > 50):</p>
                        <div class="rounded-lg overflow-hidden shadow-lg">
                            <div class="bg-gray-800 px-4 py-2 flex items-center">
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-300 text-sm ml-4">💻 PHP</span>
                            </div>
                            <pre class="bg-gray-900 text-gray-100 p-4 overflow-x-auto" x-ignore><code class="language-php">[
    'key' => 'price',
    'label' => 'Precio',
    'render' => 'row => { const v = parseFloat(row.price||0); const cls = v>50 ? "text-green-600 font-bold" : "text-gray-600"; return "<span class=\\"" + cls + "\\">$" + v.toFixed(2) + "</span>" }'
]</code></pre>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ejemplo 2: Estado -->
            <div class="mb-8">
                <h4 class="text-lg font-semibold text-gray-700 mb-3">🏷️ Badges de Estado</h4>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Renderizador Predefinido:</p>
                        <div class="rounded-lg overflow-hidden shadow-lg">
                            <div class="bg-gray-800 px-4 py-2 flex items-center">
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-300 text-sm ml-4">💻 PHP</span>
                            </div>
                            <pre class="bg-gray-900 text-gray-100 p-4 overflow-x-auto" x-ignore><code class="language-php">[
    'key' => 'status',
    'label' => 'Estado',
    'render' => 'statusBadge',  // ✅ Badge con colores automáticos
    'cellClass' => 'text-center'
]</code></pre>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Renderizador Personalizado:</p>
                        <div class="rounded-lg overflow-hidden shadow-lg">
                            <div class="bg-gray-800 px-4 py-2 flex items-center">
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-300 text-sm ml-4">💻 PHP</span>
                            </div>
                            <pre class="bg-gray-900 text-gray-100 p-4 overflow-x-auto" x-ignore><code class="language-php">[
    'key' => 'status',
    'label' => 'Estado',
    'render' => 'row => "<span class=\\"px-2 py-1 rounded text-xs font-semibold " + (row.status === "Activo" ? "bg-green-100 text-green-800" : "bg-red-100 text-red-800") + "\\">" + row.status + "</span>"',
    'cellClass' => 'text-center'
]</code></pre>
                        </div>
                    </div>
                </div>
                <div class="mt-4 bg-blue-50 p-3 rounded">
                    <p class="text-sm text-blue-700">
                        <strong>Resultado:</strong> <span class="px-2 py-1 rounded text-xs font-semibold bg-green-100 text-green-800">Completada</span>, <span class="px-2 py-1 rounded text-xs font-semibold bg-yellow-100 text-yellow-800">En Progreso</span>, <span class="px-2 py-1 rounded text-xs font-semibold bg-red-100 text-red-800">Pendiente</span>
                    </p>
                </div>
            </div>

            <!-- Ejemplo 3: Acciones -->
            <div class="mb-8">
                <h4 class="text-lg font-semibold text-gray-700 mb-3">⚡ Botones de Acción</h4>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Renderizador Predefinido:</p>
                        <div class="rounded-lg overflow-hidden shadow-lg">
                            <div class="bg-gray-800 px-4 py-2 flex items-center">
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-300 text-sm ml-4">💻 PHP</span>
                            </div>
                            <pre class="bg-gray-900 text-gray-100 p-4 overflow-x-auto" x-ignore><code class="language-php">[
    'key' => 'actions',
    'label' => 'Acciones',
    'render' => 'actions',  // ✅ Botones Ver/Editar/Eliminar
    'cellClass' => 'text-center'
]</code></pre>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Renderizador Personalizado:</p>
                        <div class="rounded-lg overflow-hidden shadow-lg">
                            <div class="bg-gray-800 px-4 py-2 flex items-center">
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-300 text-sm ml-4">💻 PHP</span>
                            </div>
                            <pre class="bg-gray-900 text-gray-100 p-4 overflow-x-auto" x-ignore><code class="language-php">[
    'key' => 'actions',
    'label' => 'Acciones',
    'render' => 'row => `
        <div class="flex gap-2">
            <button class="px-2 py-1 bg-blue-500 text-white rounded text-xs" onclick="view(row.id)">Ver</button>
            <button class="px-2 py-1 bg-amber-500 text-white rounded text-xs" onclick="edit(row.id)">Editar</button>
        </div>
    `',
    'cellClass' => 'text-center'
]</code></pre>
                        </div>
                    </div>
                </div>
                <div class="mt-4 bg-blue-50 p-3 rounded">
                    <p class="text-sm text-blue-700">
                        <strong>Resultado:</strong> <button class="px-2 py-1 bg-blue-500 text-white rounded text-xs">👁️</button> <button class="px-2 py-1 bg-amber-500 text-white rounded text-xs">✏️</button> <button class="px-2 py-1 bg-rose-500 text-white rounded text-xs">🗑️</button>
                    </p>
                </div>
            </div>
        </div>

        <!-- Flujo Backend → Frontend -->
        <div class="bg-gradient-to-r from-green-50 to-blue-50 p-6 rounded-lg">
            <h3 class="text-xl font-semibold text-green-800 mb-4">🔄 Flujo Backend → Frontend</h3>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="bg-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-3">
                        <span class="text-2xl">🎯</span>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-2">1. Configuración</h4>
                    <p class="text-sm text-gray-600">Define el renderizador en el controlador PHP</p>
                </div>
                <div class="text-center">
                    <div class="bg-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-3">
                        <span class="text-2xl">⚙️</span>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-2">2. Compilación</h4>
                    <p class="text-sm text-gray-600">Alpine.js convierte el string en función ejecutable</p>
                </div>
                <div class="text-center">
                    <div class="bg-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-3">
                        <span class="text-2xl">🎨</span>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-2">3. Renderizado</h4>
                    <p class="text-sm text-gray-600">Se aplica el formato a cada celda automáticamente</p>
                </div>
            </div>
        </div>

        <!-- Ventajas -->
        <div class="bg-white rounded-lg border border-gray-200 p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-6">✨ Ventajas del Sistema Híbrido</h3>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-green-800 mb-3">🚀 Renderizadores Predefinidos</h4>
                    <ul class="text-sm space-y-2 text-gray-600">
                        <li>• <strong>Rápidos de implementar:</strong> Solo especifica el nombre</li>
                        <li>• <strong>Consistentes:</strong> Mismo estilo en toda la aplicación</li>
                        <li>• <strong>Optimizados:</strong> Código probado y eficiente</li>
                        <li>• <strong>Reutilizables:</strong> Úsalos en múltiples tablas</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-purple-800 mb-3">🎨 Renderizadores Personalizados</h4>
                    <ul class="text-sm space-y-2 text-gray-600">
                        <li>• <strong>Flexibilidad total:</strong> Cualquier lógica que necesites</li>
                        <li>• <strong>HTML personalizado:</strong> Botones, badges, enlaces</li>
                        <li>• <strong>Integración con modales:</strong> Abre modales desde botones</li>
                        <li>• <strong>Lógica compleja:</strong> Condicionales, cálculos, etc.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Consejos -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-yellow-800 mb-4">💡 Consejos de Uso</h3>
            <div class="space-y-3 text-sm text-yellow-700">
                <div class="flex items-start">
                    <span class="text-yellow-600 mr-2">🎯</span>
                    <p><strong>Usa predefinidos para casos comunes:</strong> Precios, fechas, estados, acciones básicas</p>
                </div>
                <div class="flex items-start">
                    <span class="text-yellow-600 mr-2">🎨</span>
                    <p><strong>Usa personalizados para casos específicos:</strong> Lógica de negocio compleja, integración con otros componentes</p>
                </div>
                <div class="flex items-start">
                    <span class="text-yellow-600 mr-2">⚡</span>
                    <p><strong>Combina ambos:</strong> Puedes usar diferentes tipos de renderizadores en la misma tabla</p>
                </div>
                <div class="flex items-start">
                    <span class="text-yellow-600 mr-2">🔧</span>
                    <p><strong>Debugging:</strong> Revisa la consola del navegador si un renderizador no funciona</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Ejemplo de Código -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">💻 Ejemplo de Código - Controlador y Vista</h3>
        
        <div class="grid md:grid-cols-2 gap-6 mb-6">
            <!-- Controlador -->
            <div>
                <h4 class="font-semibold text-blue-800 mb-3">🎯 En el Controlador (PHP)</h4>
                <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm overflow-x-auto">
                    <div class="text-yellow-400 mb-2">// Datos de ejemplo</div>
                    <div>$data = [</div>
                    <div class="ml-4">[</div>
                    <div class="ml-8">'id' => 1,</div>
                    <div class="ml-8">'name' => 'Juan Pérez',</div>
                    <div class="ml-8">'status' => 'Activo',</div>
                    <div class="ml-8">'price' => 29.99,</div>
                    <div class="ml-8">'priority' => 'Alta',</div>
                    <div class="ml-8">'created_at' => '2025-10-16'</div>
                    <div class="ml-4">]</div>
                    <div>];</div>
                    <div class="mt-4 text-yellow-400">// Columnas con renderizadores</div>
                    <div>$columns = [</div>
                    <div class="ml-4">['key' => 'name', 'label' => 'Nombre'],</div>
                    <div class="ml-4">[</div>
                    <div class="ml-8">'key' => 'status',</div>
                    <div class="ml-8">'label' => 'Estado',</div>
                    <div class="ml-8 text-blue-300">'render' => 'statusBadge'</div>
                    <div class="ml-4">],</div>
                    <div class="ml-4">[</div>
                    <div class="ml-8">'key' => 'price',</div>
                    <div class="ml-8">'label' => 'Precio',</div>
                    <div class="ml-8 text-blue-300">'render' => 'currency'</div>
                    <div class="ml-4">],</div>
                    <div class="ml-4">[</div>
                    <div class="ml-8">'key' => 'priority',</div>
                    <div class="ml-8">'label' => 'Prioridad',</div>
                    <div class="ml-8 text-blue-300">'render' => 'priorityBadge'</div>
                    <div class="ml-4">],</div>
                    <div class="ml-4">[</div>
                    <div class="ml-8">'key' => 'created_at',</div>
                    <div class="ml-8">'label' => 'Creado',</div>
                    <div class="ml-8 text-blue-300">'render' => 'date'</div>
                    <div class="ml-4">],</div>
                    <div class="ml-4">[</div>
                    <div class="ml-8">'key' => 'actions',</div>
                    <div class="ml-8">'label' => 'Acciones',</div>
                    <div class="ml-8 text-blue-300">'render' => 'actions'</div>
                    <div class="ml-4">]</div>
                    <div>];</div>
                </div>
            </div>

            <!-- Vista -->
            <div>
                <h4 class="font-semibold text-purple-800 mb-3">🎨 En la Vista (Blade)</h4>
                <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm overflow-x-auto">
                    <div class="text-yellow-400 mb-2">{{-- Componente DataTable --}}</div>
                    <div>&lt;x-data-table</div>
                    <div class="ml-4">:data="$data"</div>
                    <div class="ml-4">:columns="$columns"</div>
                    <div class="ml-4">theme="corporate-blue"</div>
                    <div class="ml-4">search-placeholder="🔍 Buscar..."</div>
                    <div class="ml-4">:default-per-page="5"</div>
                    <div>/&gt;</div>
                    <div class="mt-4 text-yellow-400">// ¡Eso es todo! Los renderizadores</div>
                    <div class="text-yellow-400">// se aplican automáticamente</div>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <h4 class="font-semibold text-blue-800 mb-2">✨ Resultado Visual:</h4>
            <ul class="text-sm text-blue-700 space-y-1">
                <li>• <strong>Estado:</strong> Badge verde "Activo" con fondo verde claro</li>
                <li>• <strong>Precio:</strong> "$29.99" en verde y negrita</li>
                <li>• <strong>Prioridad:</strong> Badge rojo "Alta" con fondo rojo claro</li>
                <li>• <strong>Fecha:</strong> "16/10/2025" formateada en español</li>
                <li>• <strong>Acciones:</strong> 3 botones (👁️ Ver, ✏️ Editar, 🗑️ Eliminar)</li>
            </ul>
        </div>
    </div>

    <!-- Ejemplo Práctico -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">🚀 Ejemplo Práctico - Renderizadores en Acción</h3>
        <div class="mb-4 bg-green-50 border border-green-200 rounded-lg p-4">
            <h4 class="font-semibold text-green-800 mb-2">✨ Funcionalidades demostradas:</h4>
            <ul class="text-sm text-green-700 space-y-1">
                <li>• <strong>Monedas:</strong> Formato automático con símbolo $</li>
                <li>• <strong>Badges de estado:</strong> Colores automáticos según el estado</li>
                <li>• <strong>Badges de prioridad:</strong> Colores según nivel de prioridad</li>
                <li>• <strong>Acciones:</strong> Botones interactivos (Ver, Editar, Eliminar)</li>
                <li>• <strong>Fechas:</strong> Formato localizado en español</li>
            </ul>
        </div>
        <x-data-table 
            :data="$dataWithRenderers" 
            :columns="$columnsWithRenderers"
            theme="corporate-blue"
            search-placeholder="🔍 Buscar usuarios..." 
            empty-message="No se encontraron usuarios" 
            :default-per-page="5" />
    </div>
</div>
