// Componente de navegación AJAX para Alpine.js
document.addEventListener('alpine:init', () => {
    Alpine.data('navegacionAjax', () => ({
        openSidebar: false,
        paginaActiva: 'page1', // Página inicial
        cargando: false,
        isDesktop: false,

        init() {
            // Verificar el tamaño inicial de la ventana
            this.checkScreenSize();
            
            // Agregar listener para cambios de tamaño de ventana
            window.addEventListener('resize', () => {
                this.checkScreenSize();
            });
            
            // Cargar la página inicial al cargar la aplicación
            this.$nextTick(() => {
                this.cargarPagina(this.paginaActiva);
            });
        },

        checkScreenSize() {
            this.isDesktop = window.innerWidth >= 768;
            // En desktop, el sidebar siempre debe estar abierto
            if (this.isDesktop) {
                this.openSidebar = true;
            }
        },
        
        async cargarPagina(pagina) {
            this.paginaActiva = pagina;
            this.cargando = true;
            // Solo cerrar el sidebar en móvil
            if (!this.isDesktop) {
                this.openSidebar = false;
            }
            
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
