<div class="space-y-6">
    <header>
        <h1 class="text-2xl font-bold text-gray-800">📊 Data Tables + Modales para idiotas</h1>
        <p class="text-gray-600">Integración completa entre data tables y modales para acciones de ver, editar y eliminar.</p>
    </header>

    <!-- Documentación -->
    <div class="mb-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h2 class="text-xl font-bold text-blue-900 mb-4">📚 Documentación - Data Tables + Modales</h2>
        
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-blue-800 mb-3">💡 ¿Cómo funciona la integración?</h3>
            <p class="text-gray-700 mb-4">
                Los botones de acción en la data table disparan eventos que abren modales específicos. 
                Los datos del registro se pasan automáticamente al modal correspondiente.
            </p>
            <div class="bg-white p-4 rounded border-l-4 border-blue-500">
                <p class="text-sm text-blue-700">
                    <strong>🎯 Flujo:</strong> Botón → Evento → Modal → Datos del registro
                </p>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-semibold text-blue-800 mb-3">🏗️ Arquitectura de la Integración</h3>
            <div class="space-y-4">
                <div class="bg-white p-4 rounded border">
                    <h4 class="font-semibold text-gray-800 mb-2">1. Data Table con Acciones</h4>
                    <p class="text-sm text-gray-600 mb-2">La data table incluye botones de acción:</p>
                    <div class="bg-gray-900 text-green-400 p-3 rounded text-xs font-mono">
                        <div>render: 'actions' // Renderizador predefinido</div>
                    </div>
                </div>

                <div class="bg-white p-4 rounded border">
                    <h4 class="font-semibold text-gray-800 mb-2">2. Eventos Personalizados</h4>
                    <p class="text-sm text-gray-600 mb-2">Los botones disparan eventos con datos del registro:</p>
                    <div class="bg-gray-900 text-green-400 p-3 rounded text-xs font-mono">
                        <div>@click="openModal('view-modal', { user: row })"</div>
                    </div>
</div>

                <div class="bg-white p-4 rounded border">
                    <h4 class="font-semibold text-gray-800 mb-2">3. Modales Dinámicos</h4>
                    <p class="text-sm text-gray-600 mb-2">Los modales reciben y muestran los datos:</p>
                    <div class="bg-gray-900 text-green-400 p-3 rounded text-xs font-mono">
                        <div>x-text="modalData.user.name"</div>
        </div>
        </div>
        </div>
    </div>
</div>

    <!-- Ejemplo Práctico -->
    <div class="bg-white rounded-lg shadow-lg p-6" x-data="{
    selectedUser: {
        name: '',
        email: '',
        age: '',
        city: ''
    },
    
        showUserDetails(event) {
            this.selectedUser = event.detail.row;
            window.openModal('view-user-modal');
        },
        
        editUser(event) {
            this.selectedUser = event.detail.row;
            window.openModal('edit-user-modal');
        },
        
        deleteUser(event) {
            this.selectedUser = event.detail.row;
            window.openModal('delete-user-modal');
        },
        
        saveUser() {
            alert('✅ Usuario guardado correctamente! (Simulado)');
            window.closeModal('edit-user-modal');
        },
        
        confirmDeleteUser() {
            alert('🗑️ Usuario eliminado correctamente! (Simulado)');
            window.closeModal('delete-user-modal');
        }
    }">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">👥 Gestión de Usuarios</h2>
    <p class="text-gray-600 mb-6">
            Haz clic en los botones de acción para ver los diferentes tipos de modales:
    </p>
    
        <x-data-table 
            :data="[
                ['id' => 1, 'name' => 'Juan Pérez', 'email' => 'juan@email.com', 'age' => 25, 'city' => 'Madrid'],
                ['id' => 2, 'name' => 'María García', 'email' => 'maria@email.com', 'age' => 30, 'city' => 'Barcelona'],
                ['id' => 3, 'name' => 'Carlos López', 'email' => 'carlos@email.com', 'age' => 28, 'city' => 'Valencia'],
                ['id' => 4, 'name' => 'Ana Martín', 'email' => 'ana@email.com', 'age' => 35, 'city' => 'Sevilla'],
                ['id' => 5, 'name' => 'Luis Rodríguez', 'email' => 'luis@email.com', 'age' => 22, 'city' => 'Bilbao'],
            ]"
            :columns="[
                ['key' => 'id', 'label' => 'ID', 'headerClass' => 'w-20'],
                ['key' => 'name', 'label' => 'Nombre', 'headerClass' => 'w-1/3'],
                ['key' => 'email', 'label' => 'Email', 'headerClass' => 'w-1/3'],
                ['key' => 'age', 'label' => 'Edad', 'headerClass' => 'w-20'],
                ['key' => 'city', 'label' => 'Ciudad', 'headerClass' => 'w-1/4'],
            ]"
            :actions="[
                [
                    'key' => 'view',
                    'label' => 'Ver',
                    'icon' => '👁️',
                    'class' => 'bg-green-500 hover:bg-green-600 text-white',
                    'title' => 'Ver detalles del usuario',
                    'event' => 'show-user-details'
                ],
                [
                    'key' => 'edit',
                    'label' => 'Editar',
                    'icon' => '✏️',
                    'class' => 'bg-blue-500 hover:bg-blue-600 text-white',
                    'title' => 'Editar usuario',
                    'event' => 'edit-user'
                ],
                [
                    'key' => 'delete',
                    'label' => 'Eliminar',
                    'icon' => '🗑️',
                    'class' => 'bg-red-500 hover:bg-red-600 text-white',
                    'title' => 'Eliminar usuario',
                    'event' => 'delete-user'
                ]
            ]"
            search-placeholder="🔍 Buscar usuarios..."
            empty-message="No se encontraron usuarios"
            :default-per-page="5"
            header-class="bg-gradient-to-r from-blue-500 to-blue-600 text-white"
            row-class="hover:bg-blue-50 transition w-full"
            @show-user-details="showUserDetails($event.detail)"
            @edit-user="editUser($event.detail)"
            @delete-user="deleteUser($event.detail)"
        />
</div>

    <!-- Guía Paso a Paso -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">📋 Guía Paso a Paso: Data Tables + Modales</h3>
        
        <div class="space-y-6">
            <!-- Paso 1: Preparar los Datos -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="font-semibold text-blue-800 mb-3">📊 Paso 1: Preparar los Datos y Columnas</h4>
                <p class="text-blue-700 mb-3">Como siempre, primero defines tu data y columnas:</p>
                <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm overflow-x-auto">
                    <div class="text-yellow-400 mb-2">// En tu controlador o vista</div>
                    <div>$data = [</div>
                    <div class="ml-4">['id' => 1, 'name' => 'Juan Pérez', 'email' => 'juan@email.com', 'age' => 25],</div>
                    <div class="ml-4">['id' => 2, 'name' => 'María García', 'email' => 'maria@email.com', 'age' => 30],</div>
                    <div>];</div>
                    <div class="mt-2">$columns = [</div>
                    <div class="ml-4">['key' => 'id', 'label' => 'ID'],</div>
                    <div class="ml-4">['key' => 'name', 'label' => 'Nombre'],</div>
                    <div class="ml-4">['key' => 'email', 'label' => 'Email'],</div>
                    <div class="ml-4">['key' => 'age', 'label' => 'Edad'],</div>
                    <div>];</div>
                </div>
            </div>

            <!-- Paso 2: Configurar las Acciones -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <h4 class="font-semibold text-green-800 mb-3">⚙️ Paso 2: Configurar las Acciones</h4>
                <p class="text-green-700 mb-3">Define qué botones quieres y qué eventos disparan:</p>
                <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm overflow-x-auto">
                    <div class="text-yellow-400 mb-2">// Array de acciones</div>
                    <div>$actions = [</div>
                    <div class="ml-4">[</div>
                    <div class="ml-8">'key' => 'view',</div>
                    <div class="ml-8">'label' => 'Ver',</div>
                    <div class="ml-8">'icon' => '👁️',</div>
                    <div class="ml-8">'class' => 'bg-green-500 hover:bg-green-600 text-white',</div>
                    <div class="ml-8">'event' => 'show-user-details'  // ← Nombre del evento</div>
                    <div class="ml-4">],</div>
                    <div class="ml-4">[</div>
                    <div class="ml-8">'key' => 'edit',</div>
                    <div class="ml-8">'label' => 'Editar',</div>
                    <div class="ml-8">'icon' => '✏️',</div>
                    <div class="ml-8">'class' => 'bg-blue-500 hover:bg-blue-600 text-white',</div>
                    <div class="ml-8">'event' => 'edit-user'  // ← Nombre del evento</div>
                    <div class="ml-4">]</div>
                    <div>];</div>
                </div>
                <div class="mt-3 p-3 bg-yellow-100 rounded border-l-4 border-yellow-500">
                    <p class="text-yellow-800 text-sm">
                        <strong>💡 Importante:</strong> El campo <code>'event'</code> es el nombre del evento que se disparará cuando hagas clic en el botón. 
                        Los datos de la fila se pasarán automáticamente como <code>event.detail.row</code>.
                    </p>
                </div>
            </div>

            <!-- Paso 3: Usar el Data Table -->
            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                <h4 class="font-semibold text-purple-800 mb-3">🎯 Paso 3: Usar el Data Table</h4>
                <p class="text-purple-700 mb-3">Incluye el componente con tus datos y acciones:</p>
                <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm overflow-x-auto">
                    <div class="text-yellow-400 mb-2">// En tu vista Blade</div>
                    <div>&lt;x-data-table</div>
                    <div class="ml-4">:data="$data"</div>
                    <div class="ml-4">:columns="$columns"</div>
                    <div class="ml-4">:actions="$actions"</div>
                    <div class="ml-4">search-placeholder="🔍 Buscar..."</div>
                    <div class="ml-4">:default-per-page="10"</div>
                    <div>/&gt;</div>
                </div>
                <div class="mt-3 p-3 bg-blue-100 rounded border-l-4 border-blue-500">
                    <p class="text-blue-800 text-sm">
                        <strong>🎯 Resultado:</strong> Cuando hagas clic en cualquier botón de acción, se disparará el evento correspondiente 
                        con todos los datos de esa fila específica.
                    </p>
                </div>
            </div>

            <!-- Paso 4: Crear los Modales -->
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                <h4 class="font-semibold text-orange-800 mb-3">🪟 Paso 4: Crear los Modales</h4>
                <p class="text-orange-700 mb-3">Define los modales que se abrirán con los datos de la fila:</p>
                <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm overflow-x-auto">
                    <div class="text-yellow-400 mb-2">// Modal de Ver</div>
                    <div>&lt;x-modal id="view-user-modal" title="Ver Usuario"&gt;</div>
                    <div class="ml-4">&lt;div x-data="{ user: $store.modalData.user }"&gt;</div>
                    <div class="ml-8">&lt;h3 x-text="user.name"&gt;&lt;/h3&gt;</div>
                    <div class="ml-8">&lt;p x-text="user.email"&gt;&lt;/p&gt;</div>
                    <div class="ml-8">&lt;p x-text="user.age + ' años'"&gt;&lt;/p&gt;</div>
                    <div class="ml-4">&lt;/div&gt;</div>
                    <div>&lt;/x-modal&gt;</div>
                </div>
                <div class="mt-3 p-3 bg-green-100 rounded border-l-4 border-green-500">
                    <p class="text-green-800 text-sm">
                        <strong>✅ Automático:</strong> Los datos de la fila se cargan automáticamente en <code>$store.modalData.user</code> 
                        cuando se dispara el evento.
                    </p>
                </div>
            </div>

            <!-- Paso 5: Event Listeners (Ya están configurados) -->
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-3">🔧 Paso 5: Event Listeners (Ya Configurados)</h4>
                <p class="text-gray-700 mb-3">Los event listeners ya están configurados globalmente en <code>layouts/app.blade.php</code>:</p>
                <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm overflow-x-auto">
                    <div class="text-yellow-400 mb-2">// Ya configurado automáticamente</div>
                    <div>document.addEventListener('show-user-details', function(event) {</div>
                    <div class="ml-4">const user = event.detail.row;  // ← Datos de la fila</div>
                    <div class="ml-4">Alpine.store('modalData').setUser(user);</div>
                    <div class="ml-4">window.openModal('view-user-modal');</div>
                    <div>});</div>
                </div>
                <div class="mt-3 p-3 bg-purple-100 rounded border-l-4 border-purple-500">
                    <p class="text-purple-800 text-sm">
                        <strong>🎉 ¡Listo!</strong> Solo necesitas cambiar los nombres de los eventos y modales según tu caso de uso.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Resumen de Conceptos Clave -->
    <div class="mb-8 bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-200 rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">🎯 Conceptos Clave</h3>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h4 class="font-semibold text-blue-800 mb-3">📋 Lo que TÚ configuras:</h4>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li>✅ <strong>Datos:</strong> Tu array de datos (usuarios, productos, etc.)</li>
                    <li>✅ <strong>Columnas:</strong> Qué campos mostrar en la tabla</li>
                    <li>✅ <strong>Acciones:</strong> Qué botones quieres (Ver, Editar, Eliminar)</li>
                    <li>✅ <strong>Eventos:</strong> Nombres de eventos personalizados</li>
                    <li>✅ <strong>Modales:</strong> Contenido y estructura de tus modales</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-semibold text-purple-800 mb-3">⚙️ Lo que funciona automáticamente:</h4>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li>🔄 <strong>Event Listeners:</strong> Ya configurados globalmente</li>
                    <li>🔄 <strong>Store de Datos:</strong> Alpine.store('modalData')</li>
                    <li>🔄 <strong>Paso de Datos:</strong> event.detail.row → modalData.user</li>
                    <li>🔄 <strong>Apertura de Modales:</strong> window.openModal()</li>
                    <li>🔄 <strong>Data Table:</strong> Renderizado y funcionalidad</li>
                </ul>
            </div>
        </div>
        
        <div class="mt-6 p-4 bg-yellow-100 rounded-lg border-l-4 border-yellow-500">
            <h4 class="font-semibold text-yellow-800 mb-2">💡 Flujo de Datos:</h4>
            <p class="text-yellow-700 text-sm">
                <strong>1.</strong> Clic en botón → <strong>2.</strong> Se dispara evento con datos de la fila → 
                <strong>3.</strong> Event listener captura evento → <strong>4.</strong> Datos se guardan en store → 
                <strong>5.</strong> Modal se abre con datos automáticamente
            </p>
        </div>
    </div>

    <!-- Tipos de Acciones Disponibles -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">🎨 Tipos de Acciones Disponibles</h3>
        
        <div class="grid md:grid-cols-3 gap-4">
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-2">👁️ Ver Detalles</h4>
                <p class="text-sm text-gray-600 mb-3">Modal informativo con datos del registro.</p>
                <div class="bg-blue-50 p-3 rounded text-xs">
                    <div class="text-blue-800 font-semibold">Uso:</div>
                    <div class="text-blue-700">Mostrar información completa</div>
                </div>
            </div>
            
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-2">✏️ Editar</h4>
                <p class="text-sm text-gray-600 mb-3">Modal con formulario para editar datos.</p>
                <div class="bg-green-50 p-3 rounded text-xs">
                    <div class="text-green-800 font-semibold">Uso:</div>
                    <div class="text-green-700">Modificar información existente</div>
                </div>
            </div>
            
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-2">🗑️ Eliminar</h4>
                <p class="text-sm text-gray-600 mb-3">Modal de confirmación para eliminar.</p>
                <div class="bg-red-50 p-3 rounded text-xs">
                    <div class="text-red-800 font-semibold">Uso:</div>
                    <div class="text-red-700">Confirmar eliminación</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ejemplo Práctico con Modales -->
    <div class="bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">🎯 Ejemplo Práctico</h2>
        <p class="text-gray-600 mb-6">
            Haz clic en los botones de la tabla de arriba para ver los modales en acción:
        </p>
        
        <div class="grid md:grid-cols-3 gap-4">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="font-semibold text-blue-800 mb-2">👁️ Modal de Ver</h4>
                <p class="text-sm text-blue-700 mb-3">Muestra todos los datos del usuario seleccionado.</p>
                 <button 
                     @click="openModal('dynamic-modal', {
                         type: 'info',
                         title: 'Ver Usuario',
                         message: 'Nombre: Juan Pérez | Email: juan@email.com | Edad: 25 años | Ciudad: Madrid | Estado: Activo'
                     })"
                     class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition text-sm">
                     Ver Ejemplo
                 </button>
            </div>
            
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <h4 class="font-semibold text-green-800 mb-2">✏️ Modal de Editar</h4>
                <p class="text-sm text-green-700 mb-3">Formulario para modificar datos del usuario.</p>
                 <button 
                     @click="openModal('dynamic-modal', {
                         type: 'custom',
                         title: 'Editar Usuario',
                         message: 'Formulario de edición para: Juan Pérez'
                     })"
                     class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition text-sm">
                     Editar Ejemplo
                 </button>
            </div>

            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <h4 class="font-semibold text-red-800 mb-2">🗑️ Modal de Eliminar</h4>
                <p class="text-sm text-red-700 mb-3">Confirmación para eliminar el usuario.</p>
                 <button 
                     @click="openModal('dynamic-modal', {
                         type: 'confirm',
                         title: 'Confirmar Eliminación',
                         message: '¿Estás seguro de que quieres eliminar al usuario Juan Pérez? Esta acción no se puede deshacer.'
                     })"
                     class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition text-sm">
                     Eliminar Ejemplo
                 </button>
            </div>
        </div>
    </div>
</div>

<!-- Modales para las Acciones -->
<div x-data="{
    selectedUser: {
        name: '',
        email: '',
        age: '',
        city: ''
    },
    
    showUserDetails(event) {
        this.selectedUser = event.detail.row;
        window.openModal('view-user-modal');
    },
    
    editUser(event) {
        this.selectedUser = event.detail.row;
        window.openModal('edit-user-modal');
    },
    
    deleteUser(event) {
        this.selectedUser = event.detail.row;
        window.openModal('delete-user-modal');
    },
    
    saveUser() {
        const user = Alpine.store('modalData').getUser();
        alert(`✅ Usuario ${user.name} guardado correctamente! (Simulado)`);
        window.closeModal('edit-user-modal');
    },
    
    confirmDeleteUser() {
        const user = Alpine.store('modalData').getUser();
        alert(`🗑️ Usuario ${user.name} eliminado correctamente! (Simulado)`);
        window.closeModal('delete-user-modal');
    }
}">
    <!-- Modal de Ver Usuario -->
    <x-modal id="view-user-modal" title="Detalles del Usuario" size="md">
        <div x-data="{ user: $store.modalData.user }" x-init="
            $watch('$store.modalData.user', value => {
                if (value) {
                    user = value;
                }
            })
        ">
            <div x-show="user" class="text-center">
                <div class="w-24 h-24 bg-blue-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <span class="text-2xl font-bold text-blue-600" x-text="user.name ? user.name.charAt(0) : ''"></span>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2" x-text="user.name || ''"></h3>
                <div class="space-y-2 text-gray-600">
                    <p><strong>Email:</strong> <span x-text="user.email || ''"></span></p>
                    <p><strong>Edad:</strong> <span x-text="user.age || ''"></span> años</p>
                    <p><strong>Ciudad:</strong> <span x-text="user.city || ''"></span></p>
                </div>
            </div>
        </div>
    </x-modal>

    <!-- Modal de Editar Usuario -->
    <x-modal id="edit-user-modal" title="Editar Usuario" size="lg">
        <div x-data="{ user: $store.modalData.user }" x-init="
            $watch('$store.modalData.user', value => {
                if (value) {
                    user = value;
                }
            })
        ">
            <div x-show="user" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                    <input 
                        type="text" 
                        x-model="user.name"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input 
                        type="email" 
                        x-model="user.email"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Edad</label>
                    <input 
                        type="number" 
                        x-model="user.age"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ciudad</label>
                    <input 
                        type="text" 
                        x-model="user.city"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>
            </div>
        </div>
        
        <x-slot name="footer">
            <button 
                @click="window.closeModal('edit-user-modal')"
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition"
            >
                Cancelar
            </button>
            <button 
                @click="
                    const user = Alpine.store('modalData').getUser();
                    alert('✅ Usuario ' + user.name + ' guardado correctamente! (Simulado)');
                    window.closeModal('edit-user-modal');
                "
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
            >
                Guardar Cambios
            </button>
        </x-slot>
    </x-modal>

    <!-- Modal de Confirmación de Eliminación -->
    <x-modal id="delete-user-modal" title="Confirmar Eliminación" size="sm">
        <div x-data="{ user: $store.modalData.user }" x-init="
            $watch('$store.modalData.user', value => {
                if (value) {
                    user = value;
                }
            })
        ">
            <div x-show="user" class="text-center">
                <div class="text-6xl mb-4">⚠️</div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">¿Estás seguro?</h3>
                <p class="text-gray-600 mb-4">
                    Vas a eliminar al usuario <strong x-text="user.name || ''"></strong>.
                </p>
                <p class="text-sm text-gray-500">
                    Esta acción no se puede deshacer.
                </p>
            </div>
        </div>
        
        <x-slot name="footer">
            <button 
                @click="window.closeModal('delete-user-modal')"
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition"
            >
                Cancelar
            </button>
            <button 
                @click="
                    const user = Alpine.store('modalData').getUser();
                    alert('🗑️ Usuario ' + user.name + ' eliminado correctamente! (Simulado)');
                    window.closeModal('delete-user-modal');
                "
                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition"
            >
                Eliminar Usuario
            </button>
        </x-slot>
    </x-modal>
</div>
