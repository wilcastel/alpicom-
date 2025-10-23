// Función para formularios AJAX anidados
window.formulariosAjaxAnidado = function() {
    return {
        // Estados de carga
        cargandoGet: false,
        cargandoPost: false,
        cargandoInteractivo: false,
        mostrarFormulario: false,
        
        // Datos de formularios
        formularioGet: {
            usuario_id: '456',
            filtro: 'pendientes',
            tema: 'verde'
        },
        formularioPost: {
            nombre: 'María García',
            email: 'maria@ejemplo.com',
            categoria: 'admin'
        },
        formularioInteractivo: {
            nombre: '',
            email: '',
            telefono: '',
            categoria: '',
            comentarios: ''
        },
        
        // Métodos de envío
        async enviarFormularioGet() {
            this.cargandoGet = true;
            await loadAjaxContent('/ajax/formulario-get', 'resultado-get', { 
                showLoading: false, 
                params: this.formularioGet 
            });
            this.cargandoGet = false;
        },
        
        async enviarFormularioPost() {
            this.cargandoPost = true;
            await loadAjaxContent('/ajax/formulario-post', 'resultado-post', { 
                showLoading: false, 
                method: 'POST', 
                data: this.formularioPost 
            });
            this.cargandoPost = false;
        },
        
        async enviarFormularioInteractivo() {
            this.cargandoInteractivo = true;
            await loadAjaxContent('/ajax/formulario-interactivo', 'resultado-interactivo', { 
                showLoading: false, 
                method: 'POST', 
                data: this.formularioInteractivo 
            });
            this.cargandoInteractivo = false;
        },
        
        limpiarFormularioInteractivo() {
            this.formularioInteractivo = {
                nombre: '',
                email: '',
                telefono: '',
                categoria: '',
                comentarios: ''
            };
        }
    }
}
