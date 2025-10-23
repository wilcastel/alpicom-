{{-- 
    Ejemplo de uso del componente Accordion con datos JSON
    Este archivo muestra cómo usar el componente sin necesidad de controladores
--}}

{{-- Datos JSON de ejemplo --}}
@php
    // Datos de ejemplo en formato JSON
    $faqJsonData = '[
        {
            "id": "faq-1",
            "title": "¿Qué características están incluidas?",
            "content": "Nuestro template incluye diseño responsivo, optimización SEO, componentes reutilizables, documentación completa y soporte técnico.",
            "icon": "<svg class=\"w-5 h-5 text-blue-500\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z\"></path></svg>",
            "iconPosition": "left"
        },
        {
            "id": "faq-2",
            "title": "¿Puedo usar PayPal para pagarte?",
            "content": "Sí, aceptamos PayPal, tarjetas de crédito y otros métodos de pago seguros.",
            "icon": "<svg class=\"w-5 h-5 text-green-500\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z\"></path></svg>",
            "iconPosition": "left"
        },
        {
            "id": "faq-3",
            "title": "¿Tengo acceso a la comunidad?",
            "content": "Sí, tendrás acceso a nuestra comunidad privada donde puedes hacer preguntas y compartir experiencias.",
            "icon": "<svg class=\"w-5 h-5 text-purple-500\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z\"></path></svg>",
            "iconPosition": "left"
        }
    ]';

    // Configuración JSON de ejemplo
    $faqJsonConfig = '{
        "allowMultiple": false,
        "defaultOpen": "faq-1",
        "variant": "default",
        "size": "md",
        "colorScheme": "blue",
        "roundedTop": true,
        "title": "Preguntas Frecuentes",
        "subtitle": "Encuentra respuestas a las preguntas más comunes"
    }';

    // Datos de características en JSON
    $featuresJsonData = '[
        {
            "id": "feature-1",
            "title": "Diseño Responsivo",
            "content": "Nuestro template se adapta perfectamente a todos los dispositivos: móviles, tablets y escritorio.",
            "icon": "<svg class=\"w-5 h-5 text-blue-500\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z\"></path></svg>",
            "iconPosition": "left"
        },
        {
            "id": "feature-2",
            "title": "Optimización SEO",
            "content": "Incluye todas las mejores prácticas de SEO para mejorar tu posicionamiento en buscadores.",
            "icon": "<svg class=\"w-5 h-5 text-green-500\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z\"></path></svg>",
            "iconPosition": "left"
        },
        {
            "id": "feature-3",
            "title": "Componentes Reutilizables",
            "content": "Biblioteca completa de componentes que puedes reutilizar en todos tus proyectos.",
            "icon": "<svg class=\"w-5 h-5 text-purple-500\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z\"></path></svg>",
            "iconPosition": "left"
        }
    ]';

    // Configuración de características en JSON
    $featuresJsonConfig = '{
        "allowMultiple": true,
        "defaultOpen": null,
        "variant": "card",
        "size": "lg",
        "colorScheme": "purple",
        "roundedTop": true,
        "title": "Características Principales",
        "subtitle": "Descubre todas las funcionalidades incluidas en nuestro template"
    }';
@endphp

{{-- Uso del componente con datos JSON --}}
<div class="space-y-8">
    <h1 class="text-3xl font-bold text-gray-900">Ejemplos de Acordeón con JSON</h1>
    
    {{-- FAQ con JSON --}}
    <div>
        <h2 class="text-xl font-semibold text-gray-800 mb-4">FAQ con Datos JSON</h2>
        <x-accordion 
            id="faq-json-example"
            :json-data="$faqJsonData"
            :json-config="$faqJsonConfig"
            header-class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6"
            container-class="bg-white rounded-lg shadow-lg"
        />
    </div>

    {{-- Características con JSON --}}
    <div>
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Características con Datos JSON</h2>
        <x-accordion 
            id="features-json-example"
            :json-data="$featuresJsonData"
            :json-config="$featuresJsonConfig"
            header-class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6"
            container-class="bg-white rounded-lg shadow-lg"
        />
    </div>

    {{-- Ejemplo con JSON inline --}}
    <div>
        <h2 class="text-xl font-semibold text-gray-800 mb-4">JSON Inline</h2>
        <x-accordion 
            id="inline-json-example"
            :json-data="'[{\"id\":\"inline-1\",\"title\":\"Elemento 1\",\"content\":\"Contenido del elemento 1\",\"icon\":\"<svg class=\\\"w-5 h-5 text-red-500\\\" fill=\\\"none\\\" stroke=\\\"currentColor\\\" viewBox=\\\"0 0 24 24\\\"><path stroke-linecap=\\\"round\\\" stroke-linejoin=\\\"round\\\" stroke-width=\\\"2\\\" d=\\\"M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z\\\"></path></svg>\",\"iconPosition\":\"left\"},{\"id\":\"inline-2\",\"title\":\"Elemento 2\",\"content\":\"Contenido del elemento 2\",\"icon\":\"<svg class=\\\"w-5 h-5 text-green-500\\\" fill=\\\"none\\\" stroke=\\\"currentColor\\\" viewBox=\\\"0 0 24 24\\\"><path stroke-linecap=\\\"round\\\" stroke-linejoin=\\\"round\\\" stroke-width=\\\"2\\\" d=\\\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\\\"></path></svg>\",\"iconPosition\":\"left\"}]'"
            :json-config="'{\"allowMultiple\":true,\"variant\":\"bordered\",\"size\":\"md\",\"colorScheme\":\"green\",\"title\":\"JSON Inline\",\"subtitle\":\"Datos y configuración directamente en el componente\"}'"
            header-class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6"
            container-class="bg-white rounded-lg shadow-lg"
        />
    </div>
</div>
