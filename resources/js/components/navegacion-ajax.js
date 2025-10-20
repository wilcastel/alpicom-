// Componente de navegación AJAX para Alpine.js
document.addEventListener('alpine:init', () => {
    Alpine.data('navegacionAjax', () => ({
        openSidebar: false,
        paginaActiva: 'page1', // Página inicial
        cargando: false,

        init() {
            // Cargar la página inicial al cargar la aplicación
            this.$nextTick(() => {
                this.cargarPagina(this.paginaActiva);
            });
        },
        
        async cargarPagina(pagina) {
            this.paginaActiva = pagina;
            this.cargando = true;
            this.openSidebar = false;
            
            try {
                await loadAjaxContent(`/ajax/${pagina}`, 'contenido-ajax', { 
                    showLoading: false 
                });
            } catch (error) {
                console.error('Error al cargar página:', error);
            } finally {
                this.cargando = false;
            }
        },

        // Función para abrir modales desde cualquier página
        openModal(modalId, data = {}) {
            if (window.openModal) {
                window.openModal(modalId, data);
            }
        }
    }));
});
