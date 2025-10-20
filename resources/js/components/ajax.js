/**
 * Componente AJAX reutilizable para Alpine.js
 * Maneja peticiones AJAX con CSRF, cache y manejo de errores
 */

// Función genérica para cargar contenido AJAX
window.loadAjaxContent = async function(url, containerId, options = {}) {
    const {
        showLoading = true,
        cache = true,
        onSuccess = null,
        onError = null,
        method = 'GET',
        data = null,
        headers = {},
        params = {}
    } = options;

    const container = document.getElementById(containerId);
    if (!container) {
        console.error(`Contenedor con ID '${containerId}' no encontrado`);
        return;
    }

    // Construir URL con parámetros GET
    let finalUrl = url;
    if (Object.keys(params).length > 0) {
        const urlParams = new URLSearchParams(params);
        finalUrl = `${url}?${urlParams.toString()}`;
    }

    // Cache simple (solo para GET sin parámetros dinámicos)
    const cacheKey = method === 'GET' && Object.keys(params).length === 0 ? finalUrl : null;
    if (cache && cacheKey && window.ajaxCache && window.ajaxCache[cacheKey]) {
        container.innerHTML = window.ajaxCache[cacheKey];
        if (window.Alpine) {
            Alpine.destroyTree(container);
            Alpine.initTree(container);
        }
        if (onSuccess) onSuccess();
        return;
    }

    if (showLoading) {
        container.innerHTML = `
            <div class="flex items-center justify-center p-8">
                <div class="text-center">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
                    <p class="text-gray-600">Cargando contenido...</p>
                </div>
            </div>
        `;
    }

    try {
        // Obtener token CSRF
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        console.log('CSRF Token:', csrfToken ? 'Encontrado' : 'No encontrado');

        const fetchOptions = {
            method: method,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Cache-Control': 'no-cache',
                ...headers
            },
            credentials: 'same-origin' // Importante para cookies y sesiones
        };

        // Agregar CSRF token si está disponible
        if (csrfToken) {
            fetchOptions.headers['X-CSRF-TOKEN'] = csrfToken;
        }

        if (method === 'POST' && data) {
            if (data instanceof FormData) {
                if (csrfToken) {
                    data.append('_token', csrfToken);
                }
                delete fetchOptions.headers['Content-Type'];
                fetchOptions.body = data;
            } else {
                const formData = new FormData();
                if (csrfToken) {
                    formData.append('_token', csrfToken);
                }
                Object.keys(data).forEach(key => {
                    if (typeof data[key] === 'object') {
                        formData.append(key, JSON.stringify(data[key]));
                    } else {
                        formData.append(key, data[key]);
                    }
                });
                delete fetchOptions.headers['Content-Type'];
                fetchOptions.body = formData;
            }
        } else if (method === 'POST') {
            const formData = new FormData();
            if (csrfToken) {
                formData.append('_token', csrfToken);
            }
            delete fetchOptions.headers['Content-Type'];
            fetchOptions.body = formData;
        }

        console.log('Fetch Options:', {
            method: fetchOptions.method,
            headers: fetchOptions.headers,
            body: fetchOptions.body instanceof FormData ? 'FormData' : fetchOptions.body
        });

        const response = await fetch(finalUrl, fetchOptions);

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const html = await response.text();

        container.innerHTML = '';
        container.innerHTML = html;

        if (cache && cacheKey) {
            if (!window.ajaxCache) window.ajaxCache = {};
            window.ajaxCache[cacheKey] = html;
        }

        if (window.Alpine) {
            Alpine.destroyTree(container);
            Alpine.initTree(container);
        }

        if (onSuccess) onSuccess();

    } catch (error) {
        console.error('Error al cargar contenido:', error);
        container.innerHTML = `
            <div class="text-red-500 p-4 border border-red-200 rounded-lg">
                <h3 class="font-semibold mb-2">Error al cargar contenido</h3>
                <p>${error.message}</p>
                <button onclick="loadAjaxContent('${finalUrl}', '${containerId}', ${JSON.stringify(options)})"
                        class="mt-2 bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    Reintentar
                </button>
            </div>
        `;
        if (onError) onError(error);
    }
};

// Función helper para enlaces AJAX
window.ajaxLink = function(url, containerId, options = {}) {
    return {
        href: url,
        onclick: function(event) {
            event.preventDefault();
            loadAjaxContent(url, containerId, {
                method: 'GET',
                ...options
            });
        }
    };
};

// Función helper para formularios AJAX
window.ajaxForm = function(url, containerId, options = {}) {
    return {
        action: url,
        method: 'POST',
        onsubmit: function(event) {
            event.preventDefault();
            
            const formData = new FormData(event.target);
            
            loadAjaxContent(url, containerId, {
                method: 'POST',
                data: formData,
                ...options
            });
        }
    };
};
