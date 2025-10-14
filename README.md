# Alpicom - Componentes Reutilizables

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11.x-red.svg" alt="Laravel Version">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4.x-blue.svg" alt="Tailwind CSS Version">
  <img src="https://img.shields.io/badge/Alpine.js-3.x-green.svg" alt="Alpine.js Version">
  <img src="https://img.shields.io/badge/License-MIT-yellow.svg" alt="License">
</p>

## 🚀 Descripción

**Alpicom** es una colección de componentes reutilizables desarrollados con **Alpine.js** y **Tailwind CSS v4** que pueden ser utilizados en cualquier framework web. Diseñados para ser ligeros, accesibles y altamente personalizables.

## ✨ Características

- 🎯 **Reutilizables**: Funcionan en Laravel, Vue.js, React, o cualquier framework
- 📱 **Responsive**: Diseño adaptable a todos los dispositivos
- ♿ **Accesibles**: Cumplen con estándares de accesibilidad
- 🎨 **Personalizables**: Fácilmente configurables y estilizables
- ⚡ **Ligeros**: Sin dependencias pesadas
- 🔧 **Modernos**: Utilizan las últimas versiones de Alpine.js y Tailwind CSS

## 📦 Componentes Disponibles

### 🔢 DataTable
Tabla de datos interactiva con funcionalidades avanzadas:
- Ordenamiento por columnas
- Búsqueda global
- Paginación
- Acciones personalizables
- Responsive design

### 🪟 Modal
Modal reutilizable con múltiples configuraciones:
- Múltiples tamaños y posiciones
- Animaciones suaves
- Contenido dinámico
- Callbacks configurables

## 🛠️ Instalación

### Prerrequisitos
- PHP 8.2+
- Composer
- Node.js 18+
- npm o yarn

### 1. Clonar el repositorio
```bash
git clone https://github.com/wilcastel/alpicom-.git
cd alpicom-
```

### 2. Instalar dependencias PHP
```bash
composer install
```

### 3. Instalar dependencias JavaScript
```bash
npm install
```

### 4. Configurar entorno
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Compilar assets
```bash
npm run dev
```

## 🚀 Uso Rápido

### Ver ejemplos en acción
```bash
php artisan serve
```
Visita: `http://localhost:8000/examples`

### Usar componentes en tu proyecto

```html




```

## 📚 Documentación

Para documentación completa, ejemplos de uso y guías de personalización, consulta [COMPONENTS.md](COMPONENTS.md).

## 🎯 Roadmap

- [ ] Componente Dropdown
- [ ] Componente Tabs
- [ ] Componente Accordion
- [ ] Componente Toast/Notification
- [ ] Componente DatePicker
- [ ] Componente FileUpload
- [ ] Temas predefinidos
- [ ] Storybook para documentación

## 🤝 Contribuir

Las contribuciones son bienvenidas. Por favor:

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo [LICENSE](LICENSE) para más detalles.

## 👥 Equipo

- **Wilmer Castellanos** - *Desarrollo* - [wilcastel](https://github.com/wilcastel)

## 🆘 Soporte

Si tienes preguntas o necesitas ayuda:

1. Revisa la [documentación](COMPONENTS.md)
2. Mira los ejemplos en `/examples`
3. Abre un [issue](https://github.com/wilcastel/alpicom-/issues)
4. Contacta al equipo de desarrollo

---

**Desarrollado con ❤️ usando Alpine.js y Tailwind CSS v4**