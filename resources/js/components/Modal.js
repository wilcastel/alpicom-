// Componente Modal para Alpine.js
document.addEventListener('alpine:init', () => {
    Alpine.data('modal', (config = {}) => ({
        // Configuración
        id: config.id || 'modal',
        closable: config.closable !== false,
        backdrop: config.backdrop !== false,
        persistent: config.persistent || false,
        closeOnEscape: config.closeOnEscape !== false,

        // Estado
        isOpen: false,
        title: config.title || 'Modal',
        modalData: null,

        // Métodos
        open() {
            this.isOpen = true;
            document.body.style.overflow = 'hidden';
            this.$dispatch('modal-opened', { id: this.id });
        },

        close() {
            if (!this.closable) return;
            
            this.isOpen = false;
            document.body.style.overflow = '';
            this.$dispatch('modal-closed', { id: this.id });
        },

        toggle() {
            this.isOpen ? this.close() : this.open();
        },

        // Método para cambiar el título dinámicamente
        setTitle(newTitle) {
            this.title = newTitle;
        },

        // Método para abrir con datos específicos
        openWith(data = {}) {
            if (data.title) {
                this.title = data.title;
            }
            this.modalData = data;
            this.open();
            this.$dispatch('modal-data-loaded', { id: this.id, data });
        }
    }));

    // Función global para abrir modales
    window.openModal = function(modalId, data = {}) {
        // Buscar todos los elementos con x-data que contengan modal
        const modalElements = document.querySelectorAll('[x-data*="modal"]');
        
        let modalElement = null;
        modalElements.forEach(element => {
            const xData = element.getAttribute('x-data');
            if (xData && xData.includes(`'${modalId}'`)) {
                modalElement = element;
            }
        });
        
        if (modalElement) {
            const modalData = Alpine.$data(modalElement);
            if (modalData) {
                modalData.openWith(data);
            }
        }
    };

    // Función global para cerrar modales
    window.closeModal = function(modalId) {
        const modalElements = document.querySelectorAll('[x-data*="modal"]');
        let modalElement = null;
        modalElements.forEach(element => {
            const xData = element.getAttribute('x-data');
            if (xData && xData.includes(`'${modalId}'`)) {
                modalElement = element;
            }
        });
        
        if (modalElement) {
            const modalData = Alpine.$data(modalElement);
            if (modalData) {
                modalData.close();
            }
        }
    };

    // Store global para datos de modales
    Alpine.store('modalData', {
        user: null,
        
        setUser(userData) {
            this.user = userData;
        },
        
        getUser() {
            return this.user;
        },
        
        clearUser() {
            this.user = null;
        }
    });
});

