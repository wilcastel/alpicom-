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
            this.open();
            this.$dispatch('modal-data-loaded', { id: this.id, data });
        }
    }));

    // Función global para abrir modales
    window.openModal = function(modalId, data = {}) {
        console.log('=== ABRIENDO MODAL ===');
        console.log('ID:', modalId);
        console.log('Data:', data);
        
        // Buscar todos los elementos con x-data que contengan modal
        const modalElements = document.querySelectorAll('[x-data*="modal"]');
        console.log('Elementos modal encontrados:', modalElements.length);
        
        let modalElement = null;
        modalElements.forEach(element => {
            const xData = element.getAttribute('x-data');
            if (xData && xData.includes(`'${modalId}'`)) {
                modalElement = element;
                console.log('Modal encontrado por ID:', modalId);
            }
        });
        
        if (modalElement) {
            console.log('Modal encontrado:', modalElement);
            const modalData = Alpine.$data(modalElement);
            if (modalData) {
                console.log('Datos del modal:', modalData);
                modalData.openWith(data);
                console.log('Modal abierto exitosamente');
            } else {
                console.error('No se pudo obtener los datos del modal');
            }
        } else {
            console.error(`Modal con ID '${modalId}' no encontrado`);
            // Listar todos los IDs disponibles para debugging
            modalElements.forEach((element, index) => {
                const xData = element.getAttribute('x-data');
                console.log(`Modal ${index}:`, xData);
            });
        }
    };

    // Función global para cerrar modales
    window.closeModal = function(modalId) {
        console.log('Cerrando modal con ID:', modalId);
        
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
        } else {
            console.error(`Modal con ID '${modalId}' no encontrado`);
        }
    };
});

