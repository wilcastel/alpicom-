<nav class="py-4">
    <ul class="space-y-2">

        <li>
            <a href="#" @click.prevent="cargarPagina('page1')" 
                class="flex items-center space-x-3 px-4 py-2 hover:bg-gray-100 rounded-lg transition-colors" 
                :class="{ 'bg-gray-100': paginaActiva === 'page1' }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span :class="{ 'block opacity-100': openSidebar || isDesktop, 'hidden opacity-0': !openSidebar && !isDesktop }" 
                        class="text-gray-700 transition-opacity duration-300">Datatables (Arrays)</span>
            </a>
        </li>

        <li>
            <a href="#" @click.prevent="cargarPagina('page2')" 
                class="flex items-center space-x-3 px-4 py-2 hover:bg-gray-100 rounded-lg transition-colors" 
                :class="{ 'bg-gray-100': paginaActiva === 'page2' }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span :class="{ 'block opacity-100': openSidebar || isDesktop, 'hidden opacity-0': !openSidebar && !isDesktop }" 
                        class="text-gray-700 transition-opacity duration-300">Datatables (Eloquent)</span>
            </a>
        </li>

        <li>
            <a href="#" @click.prevent="cargarPagina('page3')" 
                class="flex items-center space-x-3 px-4 py-2 hover:bg-gray-100 rounded-lg transition-colors" 
                :class="{ 'bg-gray-100': paginaActiva === 'page3' }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span :class="{ 'block opacity-100': openSidebar || isDesktop, 'hidden opacity-0': !openSidebar && !isDesktop }" 
                        class="text-gray-700 transition-opacity duration-300">Datatables (API)</span>
            </a>
        </li>

        <li>
            <a href="#" @click.prevent="cargarPagina('page4')" 
                class="flex items-center space-x-3 px-4 py-2 hover:bg-gray-100 rounded-lg transition-colors" 
                :class="{ 'bg-gray-100': paginaActiva === 'page4' }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span :class="{ 'block opacity-100': openSidebar || isDesktop, 'hidden opacity-0': !openSidebar && !isDesktop }" 
                        class="text-gray-700 transition-opacity duration-300">Datatables (Redenrización)</span>
            </a>
        </li>

        <li>
            <a href="#" @click.prevent="cargarPagina('page5')" 
                class="flex items-center space-x-3 px-4 py-2 hover:bg-gray-100 rounded-lg transition-colors" 
                :class="{ 'bg-gray-100': paginaActiva === 'page5' }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span :class="{ 'block opacity-100': openSidebar || isDesktop, 'hidden opacity-0': !openSidebar && !isDesktop }" 
                        class="text-gray-700 transition-opacity duration-300">Modales</span>
            </a>
        </li>

        <li>
            <a href="#" @click.prevent="cargarPagina('page6')" 
                class="flex items-center space-x-3 px-4 py-2 hover:bg-gray-100 rounded-lg transition-colors" 
                :class="{ 'bg-gray-100': paginaActiva === 'page6' }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span :class="{ 'block opacity-100': openSidebar || isDesktop, 'hidden opacity-0': !openSidebar && !isDesktop }" 
                        class="text-gray-700 transition-opacity duration-300"> Modales en datatables</span>
            </a>
        </li>

        <li>
            <a href="{{ route('ajax.avanzado') }}" 
                class="flex items-center space-x-3 px-4 py-2 hover:bg-gray-100 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span :class="{ 'block opacity-100': openSidebar || isDesktop, 'hidden opacity-0': !openSidebar && !isDesktop }" 
                        class="text-gray-700 transition-opacity duration-300">Ajax Avanzado</span>
            </a>
        </li>
        <li>
            <button @click="cargarPagina('page8')" 
                    :class="paginaActiva === 'page8' ? 'bg-blue-100 text-blue-700 border-l-4 border-blue-500' : 'text-gray-700 hover:bg-gray-100'"
                    class="flex items-center space-x-3 px-4 py-2 rounded-lg transition w-full text-left">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span :class="{ 'block opacity-100': openSidebar || isDesktop, 'hidden opacity-0': !openSidebar && !isDesktop }" 
                        class="text-gray-700 transition-opacity duration-300">AJAX Anidado</span>
            </button>
        </li>

        <li>
            <a href="#" @click.prevent="cargarPagina('page9')" 
                class="flex items-center space-x-3 px-4 py-2 hover:bg-gray-100 rounded-lg transition-colors" 
                :class="{ 'bg-gray-100': paginaActiva === 'page9' }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span :class="{ 'block opacity-100': openSidebar || isDesktop, 'hidden opacity-0': !openSidebar && !isDesktop }" 
                        class="text-gray-700 transition-opacity duration-300">Acordeones</span>
            </a>
        </li>
    </ul>
</nav>