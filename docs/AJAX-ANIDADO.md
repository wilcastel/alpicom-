# 📚 AJAX Anidado - Guía Completa

## 🎯 ¿Qué es AJAX Anidado?

AJAX anidado ocurre cuando tienes un sistema de navegación AJAX y dentro de las páginas cargadas necesitas formularios que también usen AJAX. Es un patrón común en aplicaciones SPA (Single Page Applications).

**Ejemplo:** Navegas a una página via AJAX → Dentro de esa página hay formularios → Los formularios envían datos via AJAX → Los resultados se muestran en contenedores específicos.

## 🔧 Estrategias Disponibles

### ✅ Contenedores Específicos (Implementado)
- Cada formulario tiene su propio div de resultados
- Independientes entre sí
- Fácil de implementar y mantener

### 📡 Eventos Personalizados
- Los formularios disparan eventos que la página escucha
- Comunicación desacoplada
- Útil para múltiples componentes

### 🗄️ Store Alpine.js Compartido
- Estado global compartido entre componentes
- Datos centralizados
- Reactividad automática

### 🔄 Callbacks Personalizados
- Funciones específicas para manejar respuestas
- Control total sobre el flujo
- Útil para lógica compleja

## 🛠️ Implementación Paso a Paso

### 1. Crear Archivo JavaScript

Crear `resources/js/components/formularios-ajax-anidado.js`:

```javascript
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
```

### 2. Importar en app.js

```javascript
import './components/formularios-ajax-anidado.js';
```

### 3. Crear Rutas

```php
// routes/web.php
Route::get('/ajax/page8', [HomeController::class, 'page8']);
Route::get('/ajax/formulario-get', [HomeController::class, 'formularioGet']);
Route::post('/ajax/formulario-post', [HomeController::class, 'formularioPost']);
Route::post('/ajax/formulario-interactivo', [HomeController::class, 'formularioInteractivo']);
```

### 4. Crear Vista con Contenedores

```html
<div x-data="formulariosAjaxAnidado()">
    <!-- Formulario GET -->
    <div class="formulario-get">
        <input x-model="formularioGet.usuario_id" placeholder="Usuario ID">
        <input x-model="formularioGet.filtro" placeholder="Filtro">
        <button @click="enviarFormularioGet()" :disabled="cargandoGet">
            <span x-show="!cargandoGet">Enviar GET</span>
            <span x-show="cargandoGet">Enviando...</span>
        </button>
        <div id="resultado-get"></div>
    </div>
    
    <!-- Formulario POST -->
    <div class="formulario-post">
        <input x-model="formularioPost.nombre" placeholder="Nombre">
        <input x-model="formularioPost.email" placeholder="Email">
        <button @click="enviarFormularioPost()" :disabled="cargandoPost">
            <span x-show="!cargandoPost">Enviar POST</span>
            <span x-show="cargandoPost">Enviando...</span>
        </button>
        <div id="resultado-post"></div>
    </div>
</div>
```

### 5. Crear Métodos en Controlador

```php
public function formularioGet(Request $request)
{
    $resultado = [
        'metodo' => 'GET',
        'datos_recibidos' => $request->all(),
        'timestamp' => now()->format('Y-m-d H:i:s'),
        'mensaje' => 'Formulario GET procesado correctamente'
    ];
    return view('partials.ajax-response', compact('resultado'));
}

public function formularioPost(Request $request)
{
    $datos = $request->all();
    $resultado = [
        'metodo' => 'POST',
        'datos_recibidos' => $datos,
        'timestamp' => now()->format('Y-m-d H:i:s'),
        'csrf_token' => $request->has('_token') ? 'Token CSRF válido' : 'Sin token CSRF',
        'mensaje' => 'Formulario POST procesado correctamente'
    ];
    return view('partials.ajax-response', compact('resultado'));
}
```

## 🎯 Casos de Uso Comunes

### 🔍 Filtros y Búsquedas
- Formularios GET para filtrar datos sin recargar la página
- Búsquedas en tiempo real
- Filtros de categorías, fechas, etc.

### 📝 Formularios de Contacto
- Formularios POST para enviar mensajes o datos
- Formularios de registro
- Formularios de suscripción

### ⚙️ Configuraciones
- Formularios para cambiar configuraciones de usuario
- Preferencias de aplicación
- Configuraciones de perfil

### 💬 Comentarios
- Sistemas de comentarios que se actualizan dinámicamente
- Chat en tiempo real
- Foros de discusión

## ⭐ Mejores Prácticas

### 🎯 Estructura
- **Contenedores únicos:** Cada formulario debe tener su propio div de resultados
- **IDs específicos:** Usar IDs únicos para cada contenedor de resultados
- **Separación de responsabilidades:** Un archivo JS por funcionalidad

### 🔄 Estados y UX
- **Estados de carga:** Mostrar indicadores visuales durante las peticiones
- **Feedback visual:** Mostrar mensajes de éxito/error al usuario
- **Deshabilitar botones:** Prevenir múltiples envíos durante la carga

### 🛡️ Seguridad
- **CSRF Protection:** Incluir tokens CSRF en todas las peticiones POST
- **Validación:** Validar datos tanto en frontend como backend
- **Sanitización:** Limpiar datos de entrada

### 🚨 Manejo de Errores
- **Try-catch:** Implementar manejo de errores de red
- **Timeouts:** Configurar timeouts para peticiones
- **Fallbacks:** Proporcionar alternativas cuando falla AJAX

## 📋 Ejemplo Completo

### JavaScript
```javascript
window.miFormulario = function() {
    return {
        datos: { nombre: '', email: '' },
        cargando: false,
        
        async enviar() {
            this.cargando = true;
            try {
                await loadAjaxContent('/ajax/mi-formulario', 'resultado', {
                    method: 'POST',
                    data: this.datos
                });
            } catch (error) {
                console.error('Error:', error);
                alert('Error al enviar el formulario');
            } finally {
                this.cargando = false;
            }
        }
    }
}
```

### Vista
```html
<div x-data="miFormulario()">
    <input x-model="datos.nombre" placeholder="Nombre" required>
    <input x-model="datos.email" placeholder="Email" type="email" required>
    <button @click="enviar()" :disabled="cargando">
        <span x-show="!cargando">Enviar</span>
        <span x-show="cargando">Enviando...</span>
    </button>
    <div id="resultado"></div>
</div>
```

### Ruta
```php
Route::post('/ajax/mi-formulario', [Controller::class, 'miFormulario']);
```

### Controlador
```php
public function miFormulario(Request $request) {
    $request->validate([
        'nombre' => 'required|string|max:255',
        'email' => 'required|email|max:255'
    ]);
    
    $resultado = [
        'datos' => $request->all(),
        'timestamp' => now(),
        'mensaje' => 'Formulario procesado correctamente'
    ];
    
    return view('partials.ajax-response', compact('resultado'));
}
```

## 🔧 Troubleshooting

### Error: "function is not defined"
- **Causa:** La función no está disponible globalmente
- **Solución:** Asegúrate de que la función esté en `window.functionName`

### Error: "container not found"
- **Causa:** El contenedor de resultados no existe
- **Solución:** Verifica que el ID del contenedor coincida

### Error: "CSRF token mismatch"
- **Causa:** Token CSRF inválido o faltante
- **Solución:** Incluye el token CSRF en las peticiones POST

### Variables no reactivas
- **Causa:** Variables no están en el scope de Alpine.js
- **Solución:** Asegúrate de que todas las variables estén en el objeto retornado por la función

## 📚 Recursos Adicionales

- [Alpine.js Documentation](https://alpinejs.dev/)
- [Laravel AJAX Guide](https://laravel.com/docs/requests)
- [CSRF Protection](https://laravel.com/docs/csrf)
- [Vite Build Tool](https://vitejs.dev/)

---

**Última actualización:** 24 de octubre de 2025
**Versión:** 1.0.0
