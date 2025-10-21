<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Demo Components - Laravel + Alpine.js + Tailwind</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])    
</head>
<body>
    <div x-data="navegacionAjax()" class="flex flex-col md:flex-row min-h-screen">
        <aside class="bg-white shadow-lg transition-all duration-300 ease-in-out fixed md:static inset-y-0 left-0 z-50 w-20 md:w-64"
               :class="{ 'w-64': openSidebar, 'hidden md:block': !openSidebar }">
            <div class="p-4 flex items-center justify-between border-b">
                <h1 :class="{ 'opacity-100': openSidebar || window.innerWidth >= 768, 'opacity-0 hidden': !openSidebar && window.innerWidth < 768 }" 
                    class="text-xl font-bold text-green-600 transition-opacity duration-300">AlpiCom</h1>
                <button @click="openSidebar = !openSidebar" class="md:hidden p-2 rounded-full hover:bg-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
            @include('partials.nav')
        </aside>
        <main class="flex-1 p-4 md:p-6 overflow-y-auto">
            <div class="md:hidden flex justify-between items-center mb-4">
                <h1 class="text-xl font-bold text-gray-800">E-Commerce</h1>
                <button @click="openSidebar = !openSidebar" class="p-2 rounded-full hover:bg-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
            
            <!-- Contenido AJAX -->
            <div id="contenido-ajax" class="min-h-96">
                <div class="text-center py-16">
                    <div class="text-6xl mb-4">👆</div>
                    <h2 class="text-2xl font-semibold text-gray-700 mb-2">Selecciona una página</h2>
                    <p class="text-gray-600">Haz clic en uno de los enlaces del menú lateral para cargar el contenido</p>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal dinámico -->
    <x-modal id="dynamic-modal" />

    <!-- Event Listeners Globales para Modales -->
    <script>
        // Event listeners globales para los modales de la página 6
        document.addEventListener('show-user-details', function(event) {
            console.log('🎯 Evento show-user-details recibido:', event.detail);
            const user = event.detail.row;
            Alpine.store('modalData').setUser(user);
            window.openModal('view-user-modal');
        });

        document.addEventListener('edit-user', function(event) {
            console.log('🎯 Evento edit-user recibido:', event.detail);
            const user = event.detail.row;
            Alpine.store('modalData').setUser(user);
            window.openModal('edit-user-modal');
        });

        document.addEventListener('delete-user', function(event) {
            console.log('🎯 Evento delete-user recibido:', event.detail);
            const user = event.detail.row;
            Alpine.store('modalData').setUser(user);
            window.openModal('delete-user-modal');
        });
    </script>
</body>
</html>
