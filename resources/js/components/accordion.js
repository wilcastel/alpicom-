// Componente Accordion para Alpine.js
document.addEventListener('alpine:init', () => {
    Alpine.data('accordion', (config = {}) => ({
        // Configuración
        allowMultiple: config.allowMultiple || false,
        defaultOpen: config.defaultOpen || null,
        animation: config.animation !== false,
        animationDuration: config.animationDuration || 300,
        
        // Estado
        activeItems: new Set(),
        
        init() {
            // Si hay un elemento por defecto abierto, agregarlo
            if (this.defaultOpen) {
                this.activeItems.add(this.defaultOpen);
            }
            
            // Emitir evento de inicialización
            this.$dispatch('accordion-initialized', { 
                activeItems: Array.from(this.activeItems),
                allowMultiple: this.allowMultiple 
            });
        },
        
        // Métodos
        toggle(itemId) {
            if (this.activeItems.has(itemId)) {
                this.close(itemId);
            } else {
                this.open(itemId);
            }
        },
        
        open(itemId) {
            // Si no permite múltiples, cerrar todos los demás
            if (!this.allowMultiple) {
                this.activeItems.clear();
            }
            
            this.activeItems.add(itemId);
            this.$dispatch('accordion-item-opened', { itemId, activeItems: Array.from(this.activeItems) });
        },
        
        close(itemId) {
            this.activeItems.delete(itemId);
            this.$dispatch('accordion-item-closed', { itemId, activeItems: Array.from(this.activeItems) });
        },
        
        isOpen(itemId) {
            return this.activeItems.has(itemId);
        },
        
        openAll() {
            // Solo funciona si allowMultiple es true
            if (this.allowMultiple) {
                const allItems = this.getAllItemIds();
                this.activeItems = new Set(allItems);
                this.$dispatch('accordion-all-opened', { activeItems: Array.from(this.activeItems) });
            }
        },
        
        closeAll() {
            this.activeItems.clear();
            this.$dispatch('accordion-all-closed', { activeItems: Array.from(this.activeItems) });
        },
        
        getAllItemIds() {
            // Obtener todos los IDs de elementos del acordeón
            const accordionElement = this.$el;
            const items = accordionElement.querySelectorAll('[data-accordion-item]');
            return Array.from(items).map(item => item.getAttribute('data-accordion-item'));
        },
        
        // Método para obtener el estado actual
        getState() {
            return {
                activeItems: Array.from(this.activeItems),
                allowMultiple: this.allowMultiple,
                totalItems: this.getAllItemIds().length
            };
        }
    }));
    
    // Función global para controlar acordeones
    window.accordionControl = {
        // Abrir elemento específico
        openItem(accordionId, itemId) {
            const accordionElement = document.querySelector(`[data-accordion-id="${accordionId}"]`);
            if (accordionElement) {
                const accordionData = Alpine.$data(accordionElement);
                if (accordionData && accordionData.open) {
                    accordionData.open(itemId);
                }
            }
        },
        
        // Cerrar elemento específico
        closeItem(accordionId, itemId) {
            const accordionElement = document.querySelector(`[data-accordion-id="${accordionId}"]`);
            if (accordionElement) {
                const accordionData = Alpine.$data(accordionElement);
                if (accordionData && accordionData.close) {
                    accordionData.close(itemId);
                }
            }
        },
        
        // Toggle elemento específico
        toggleItem(accordionId, itemId) {
            const accordionElement = document.querySelector(`[data-accordion-id="${accordionId}"]`);
            if (accordionElement) {
                const accordionData = Alpine.$data(accordionElement);
                if (accordionData && accordionData.toggle) {
                    accordionData.toggle(itemId);
                }
            }
        },
        
        // Abrir todos los elementos
        openAll(accordionId) {
            const accordionElement = document.querySelector(`[data-accordion-id="${accordionId}"]`);
            if (accordionElement) {
                const accordionData = Alpine.$data(accordionElement);
                if (accordionData && accordionData.openAll) {
                    accordionData.openAll();
                }
            }
        },
        
        // Cerrar todos los elementos
        closeAll(accordionId) {
            const accordionElement = document.querySelector(`[data-accordion-id="${accordionId}"]`);
            if (accordionElement) {
                const accordionData = Alpine.$data(accordionElement);
                if (accordionData && accordionData.closeAll) {
                    accordionData.closeAll();
                }
            }
        },
        
        // Obtener estado del acordeón
        getState(accordionId) {
            const accordionElement = document.querySelector(`[data-accordion-id="${accordionId}"]`);
            if (accordionElement) {
                const accordionData = Alpine.$data(accordionElement);
                if (accordionData && accordionData.getState) {
                    return accordionData.getState();
                }
            }
            return null;
        }
    };
});
