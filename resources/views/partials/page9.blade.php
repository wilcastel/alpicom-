<div class="space-y-8">
    <!-- Título de la página -->
    <div class="text-center">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Componente Acordeón</h1>
        <p class="text-gray-600">Ejemplos de implementación del componente de acordeón reutilizable con datos del controlador</p>
    </div>

    <!-- Acordeón con datos del controlador - FAQ -->
    <div class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800">📋 FAQ con Esquema Azul</h2>
        <p class="text-gray-600">Acordeón de preguntas frecuentes usando esquema de colores azul</p>
        
        <x-accordion 
            id="faq-accordion"
            :data="$faqData"
            :config="$accordionConfigs['faq']"
            title="Preguntas Frecuentes"
            subtitle="Encuentra respuestas a las preguntas más comunes sobre nuestro producto"
            header-class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6"
            container-class="bg-white rounded-lg shadow-lg"
        />
    </div>

    <!-- Acordeón con datos del controlador - Características -->
    <div class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800">✨ Características con Esquema Púrpura</h2>
        <p class="text-gray-600">Acordeón de características usando esquema de colores púrpura</p>
        
        <x-accordion 
            id="features-accordion"
            :data="$featuresData"
            :config="$accordionConfigs['features']"
            title="Características Principales"
            subtitle="Descubre todas las funcionalidades incluidas en nuestro template"
            header-class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6"
            container-class="bg-white rounded-lg shadow-lg"
        />
    </div>

    <!-- Acordeón con datos del controlador - Soporte -->
    <div class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800">🛠️ Soporte con Esquema Verde</h2>
        <p class="text-gray-600">Acordeón de soporte usando esquema de colores verde</p>
        
        <x-accordion 
            id="support-accordion"
            :data="$supportData"
            :config="$accordionConfigs['support']"
            title="Soporte Técnico"
            subtitle="Información sobre nuestro servicio de soporte"
            header-class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6"
            container-class="bg-white rounded-lg shadow-lg"
        />
    </div>

    <!-- Acordeón con datos del controlador - Precios -->
    <div class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800">💰 Precios con Esquema Rojo</h2>
        <p class="text-gray-600">Acordeón de precios usando esquema de colores rojo</p>
        
        <x-accordion 
            id="pricing-accordion"
            :data="$pricingData"
            :config="$accordionConfigs['pricing']"
            title="Planes y Precios"
            subtitle="Elige el plan que mejor se adapte a tus necesidades"
            header-class="bg-gradient-to-r from-red-500 to-red-600 text-white p-6"
            container-class="bg-white rounded-lg shadow-lg"
        />
    </div>

    <!-- Acordeón con colores directos -->
    <div class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800">🎨 Colores Directos de Tailwind</h2>
        <p class="text-gray-600">Usa cualquier color de Tailwind directamente sin presets</p>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Emerald -->
            <div>
                <h3 class="text-lg font-medium text-gray-700 mb-2">Color Emerald-500</h3>
                <x-accordion 
                    id="emerald-accordion"
                    :data="$customColorData"
                    :allow-multiple="true"
                    variant="bordered"
                    size="md"
                    primary-color="emerald-500"
                    container-border="border border-emerald-200"
                    header-border="border-b border-emerald-200"
                    item-border="border-b border-emerald-100"
                    item-border-first="border-t-0"
                    title="Colores Personalizados"
                    subtitle="Usando emerald-500 directamente"
                    header-class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-white p-4"
                    container-class="bg-white rounded-lg shadow-lg"
                />
            </div>
            
            <!-- Orange -->
            <div>
                <h3 class="text-lg font-medium text-gray-700 mb-2">Color Orange-600</h3>
                <x-accordion 
                    id="orange-accordion"
                    :data="$customColorData"
                    :allow-multiple="true"
                    variant="card"
                    size="md"
                    primary-color="orange-600"
                    container-border="border border-orange-200"
                    header-border="border-b border-orange-200"
                    item-border="border-b border-orange-100"
                    item-border-first="border-t-0"
                    title="Colores Personalizados"
                    subtitle="Usando orange-600 directamente"
                    header-class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-4"
                    container-class="bg-white rounded-lg shadow-lg"
                />
            </div>
        </div>
    </div>

    <!-- Acordeón modo oscuro -->
    <div class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800">🌙 Modo Oscuro</h2>
        <p class="text-gray-600">Acordeón con modo oscuro habilitado</p>
        
        <x-accordion 
            id="dark-accordion"
            :data="$darkModeData"
            :allow-multiple="true"
            variant="card"
            size="md"
            color-scheme="indigo"
            :dark-mode="true"
            title="Modo Oscuro"
            subtitle="Colores adaptados automáticamente para modo oscuro"
            header-class="bg-gradient-to-r from-gray-800 to-gray-900 text-white p-6"
            container-class="bg-gray-800 rounded-lg shadow-lg"
        />
    </div>

    <!-- Acordeón con bordes redondeados -->
    <div class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800">🔄 Bordes Redondeados</h2>
        <p class="text-gray-600">Acordeón con bordes redondeados en la parte superior</p>
        
        <x-accordion 
            id="rounded-accordion"
            :data="$roundedData"
            :allow-multiple="true"
            variant="card"
            size="md"
            color-scheme="blue"
            :rounded-top="true"
            title="Bordes Redondeados"
            subtitle="Diseño más suave con bordes redondeados en la parte superior"
            header-class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6"
            container-class="bg-white rounded-lg shadow-lg"
        />
    </div>

    <!-- Acordeón con colores de texto personalizados -->
    <div class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800">🎨 Colores de Texto Personalizados</h2>
        <p class="text-gray-600">Personaliza el color del texto en el header del acordeón</p>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Texto oscuro en header claro -->
            <div>
                <h3 class="text-lg font-medium text-gray-700 mb-2">Texto Oscuro en Header Claro</h3>
                <x-accordion 
                    id="light-text-accordion"
                    :data="$customTextColorData"
                    :allow-multiple="true"
                    variant="bordered"
                    size="md"
                    color-scheme="yellow"
                    header-text-color="text-gray-900"
                    header-subtitle-color="text-gray-700"
                    title="Texto Personalizado"
                    subtitle="Título y subtítulo con colores personalizados"
                    header-class="bg-gradient-to-r from-yellow-200 to-yellow-300 p-6"
                    container-class="bg-white rounded-lg shadow-lg"
                />
            </div>
            
            <!-- Texto claro en header oscuro -->
            <div>
                <h3 class="text-lg font-medium text-gray-700 mb-2">Texto Claro en Header Oscuro</h3>
                <x-accordion 
                    id="dark-text-accordion"
                    :data="$customTextColorData"
                    :allow-multiple="true"
                    variant="card"
                    size="md"
                    color-scheme="purple"
                    header-text-color="text-white"
                    header-subtitle-color="text-purple-100"
                    title="Texto Personalizado"
                    subtitle="Título y subtítulo con colores personalizados"
                    header-class="bg-gradient-to-r from-purple-800 to-purple-900 p-6"
                    container-class="bg-white rounded-lg shadow-lg"
                />
            </div>
        </div>
    </div>

    <!-- Acordeón modo oscuro mejorado -->
    <div class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800">🌙 Modo Oscuro Mejorado</h2>
        <p class="text-gray-600">Acordeón con modo oscuro y mejor legibilidad de títulos</p>
        
        <x-accordion 
            id="improved-dark-accordion"
            :data="$darkModeData"
            :allow-multiple="true"
            variant="card"
            size="md"
            color-scheme="indigo"
            :dark-mode="true"
            :rounded-top="true"
            header-text-color="text-white"
            header-subtitle-color="text-indigo-200"
            title="Modo Oscuro Mejorado"
            subtitle="Títulos con mejor contraste y legibilidad"
            header-class="bg-gradient-to-r from-gray-800 to-gray-900 p-6"
            container-class="bg-gray-800 rounded-lg shadow-lg"
        />
    </div>

    <!-- Acordeones con datos JSON -->
    <div class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800">📄 Datos JSON - Uso Universal</h2>
        <p class="text-gray-600">Acordeones usando datos y configuración en formato JSON para máxima flexibilidad</p>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- FAQ con JSON -->
            <div>
                <x-accordion 
                    id="json-faq-accordion"
                    :json-data="$jsonExamples['faq']['data']"
                    :json-config="$jsonExamples['faq']['config']"
                    header-class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-4"
                    container-class="bg-white rounded-lg shadow-lg"
                />
            </div>
            
            <!-- Características con JSON -->
            <div>
                <x-accordion 
                    id="json-features-accordion"
                    :json-data="$jsonExamples['features']['data']"
                    :json-config="$jsonExamples['features']['config']"
                    header-class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-4"
                    container-class="bg-white rounded-lg shadow-lg"
                />
            </div>
            
            <!-- Soporte con JSON -->
            <div>
                <x-accordion 
                    id="json-support-accordion"
                    :json-data="$jsonExamples['support']['data']"
                    :json-config="$jsonExamples['support']['config']"
                    header-class="bg-gradient-to-r from-green-500 to-green-600 text-white p-4"
                    container-class="bg-white rounded-lg shadow-lg"
                />
            </div>
            
            <!-- Precios con JSON -->
            <div>
                <x-accordion 
                    id="json-pricing-accordion"
                    :json-data="$jsonExamples['pricing']['data']"
                    :json-config="$jsonExamples['pricing']['config']"
                    header-class="bg-gradient-to-r from-red-500 to-red-600 text-white p-4"
                    container-class="bg-white rounded-lg shadow-lg"
                />
            </div>
        </div>
    </div>


    <!-- Acordeones con bordes personalizables -->
    <div class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800">🔧 Bordes Personalizables</h2>
        <p class="text-gray-600">Sistema simple que te permite controlar exactamente cada borde</p>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Bordes por defecto -->
            <div>
                <h3 class="text-lg font-medium text-gray-700 mb-2">Bordes por Defecto</h3>
                <x-accordion 
                    id="default-borders-accordion"
                    :data="$borderExamplesData"
                    :allow-multiple="true"
                    variant="default"
                    size="md"
                    color-scheme="blue"
                    border-variant="default"
                    title="Bordes por Defecto"
                    subtitle="Estilo estándar con bordes normales"
                    header-class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-4"
                    container-class="bg-white rounded-lg shadow-lg"
                />
            </div>
            
            <!-- Bordes suaves -->
            <div>
                <h3 class="text-lg font-medium text-gray-700 mb-2">Bordes Suaves</h3>
                <x-accordion 
                    id="soft-borders-accordion"
                    :data="$borderExamplesData"
                    :allow-multiple="true"
                    variant="bordered"
                    size="md"
                    color-scheme="green"
                    border-variant="soft"
                    title="Bordes Suaves"
                    subtitle="Con colores muy sutiles"
                    header-class="bg-gradient-to-r from-green-500 to-green-600 text-white p-4"
                    container-class="bg-white rounded-lg shadow-lg"
                />
            </div>
            
            <!-- Bordes definidos -->
            <div>
                <h3 class="text-lg font-medium text-gray-700 mb-2">Bordes Definidos</h3>
                <x-accordion 
                    id="defined-borders-accordion"
                    :data="$borderExamplesData"
                    :allow-multiple="true"
                    variant="card"
                    size="md"
                    color-scheme="purple"
                    border-variant="defined"
                    title="Bordes Definidos"
                    subtitle="Con bordes más marcados"
                    header-class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-4"
                    container-class="bg-white rounded-lg shadow-lg"
                />
            </div>
            
            <!-- Sin bordes -->
            <div>
                <h3 class="text-lg font-medium text-gray-700 mb-2">Sin Bordes</h3>
                <x-accordion 
                    id="no-borders-accordion"
                    :data="$borderExamplesData"
                    :allow-multiple="true"
                    variant="minimal"
                    size="md"
                    color-scheme="red"
                    border-variant="none"
                    title="Sin Bordes"
                    subtitle="Diseño minimalista"
                    header-class="bg-gradient-to-r from-red-500 to-red-600 text-white p-4"
                    container-class="bg-white rounded-lg shadow-lg"
                />
            </div>
        </div>
        
        <!-- Ejemplo de bordes personalizados -->
        <div class="mt-6">
            <h3 class="text-lg font-medium text-gray-700 mb-2">Bordes Personalizados (Sobrescribir)</h3>
            <x-accordion 
                id="custom-borders-accordion"
                :data="$borderExamplesData"
                :allow-multiple="true"
                variant="card"
                size="md"
                color-scheme="indigo"
                border-variant="custom"
                container-border="border-2 border-indigo-300 rounded-xl"
                header-border="border-b-2 border-indigo-300"
                item-border="border-b border-indigo-100"
                item-border-first="border-t-0"
                item-border-last="border-b-0"
                title="Bordes Personalizados"
                subtitle="Control total sobre cada borde"
                header-class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white p-4"
                container-class="bg-white rounded-lg shadow-lg"
            />
        </div>
    </div>

    <!-- Acordeón básico (comportamiento original) -->
    <div class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800">Acordeón Básico</h2>
        <p class="text-gray-600">Comportamiento original: solo un elemento abierto a la vez</p>
        
        <x-accordion 
            id="basic-accordion"
            :allow-multiple="false"
            default-open="q1"
            variant="default"
            size="md"
        >
            <x-accordion-item id="q1" title="¿Qué características están incluidas?">
                <p>En nuestro template, encontrarás una variedad de características que mejoran la funcionalidad de tu sitio web. Estas incluyen un diseño responsivo para asegurar compatibilidad en todos los dispositivos, widgets personalizables para adaptar tu sitio a tus preferencias, y optimización SEO para aumentar tu visibilidad en línea.</p>
            </x-accordion-item>
            
            <x-accordion-item id="q2" title="¿Puedo usar PayPal para pagarte?">
                <p>¡Por supuesto! Ofrecemos PayPal como una opción de pago segura y conveniente para tus transacciones. Puedes usarlo para realizar pagos con facilidad.</p>
            </x-accordion-item>
            
            <x-accordion-item id="q3" title="¿Tengo acceso a la comunidad?">
                <p>Al comprar nuestro template, obtendrás acceso a nuestra próspera comunidad. Aquí, puedes participar en discusiones, buscar consejos y recibir apoyo de otros usuarios y nuestro equipo.</p>
            </x-accordion-item>
        </x-accordion>
    </div>

    <!-- Acordeón múltiple -->
    <div class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800">Acordeón Múltiple</h2>
        <p class="text-gray-600">Permite tener múltiples elementos abiertos simultáneamente</p>
        
        <x-accordion 
            id="multiple-accordion"
            :allow-multiple="true"
            variant="bordered"
            size="md"
        >
            <x-accordion-item id="m1" title="¿Puedo obtener un reembolso por si acaso?">
                <p>Tu satisfacción es nuestra prioridad. Proporcionamos una garantía de devolución de dinero de 7 días, dándote tranquilidad. Si el template no cumple con tus expectativas, puedes solicitar un reembolso dentro de este período.</p>
            </x-accordion-item>
            
            <x-accordion-item id="m2" title="¿Ofrecen soporte por email?">
                <p>Estamos comprometidos a asistirte. Ofrecemos soporte por email para abordar cualquier pregunta o problema que puedas encontrar mientras usas nuestro template. Contáctanos, y estaremos felices de ayudar.</p>
            </x-accordion-item>
            
            <x-accordion-item id="m3" title="¿Las actualizaciones son gratuitas de por vida?">
                <p>Como cliente valorado, disfrutarás de actualizaciones gratuitas para el template. Estas actualizaciones continuarán estando disponibles para ti mientras sigas siendo cliente, asegurando que tu template se mantenga actual y relevante.</p>
            </x-accordion-item>
        </x-accordion>
    </div>

    <!-- Acordeón con variantes -->
    <div class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800">Variantes de Acordeón</h2>
        <p class="text-gray-600">Diferentes estilos y tamaños disponibles</p>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Acordeón minimal -->
            <div>
                <h3 class="text-lg font-medium text-gray-700 mb-2">Estilo Minimal</h3>
                <x-accordion 
                    id="minimal-accordion"
                    :allow-multiple="true"
                    variant="minimal"
                    size="sm"
                >
                    <x-accordion-item id="min1" title="Característica 1">
                        <p>Descripción de la característica 1 en estilo minimal.</p>
                    </x-accordion-item>
                    
                    <x-accordion-item id="min2" title="Característica 2">
                        <p>Descripción de la característica 2 en estilo minimal.</p>
                    </x-accordion-item>
                </x-accordion>
            </div>
            
            <!-- Acordeón card -->
            <div>
                <h3 class="text-lg font-medium text-gray-700 mb-2">Estilo Card</h3>
                <x-accordion 
                    id="card-accordion"
                    :allow-multiple="true"
                    variant="card"
                    size="lg"
                >
                    <x-accordion-item id="card1" title="Característica 1">
                        <p>Descripción de la característica 1 en estilo card con sombra.</p>
                    </x-accordion-item>
                    
                    <x-accordion-item id="card2" title="Característica 2">
                        <p>Descripción de la característica 2 en estilo card con sombra.</p>
                    </x-accordion-item>
                </x-accordion>
            </div>
        </div>
    </div>


    <!-- Documentación del componente -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h2 class="text-xl font-bold text-blue-900 mb-4">📚 Documentación - Componente Acordeón</h2>
        
        <div class="space-y-6">
            <!-- Cómo funciona -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">🔧 Cómo funciona este ejemplo:</h3>
                <ul class="list-disc list-inside text-blue-700 space-y-1">
                    <li><strong>Controlador:</strong> Envía datos estructurados al componente</li>
                    <li><strong>Configuración:</strong> Define comportamiento y estilos del acordeón</li>
                    <li><strong>Componente:</strong> Procesa automáticamente los datos</li>
                    <li><strong>Vista:</strong> Renderiza el acordeón con datos dinámicos</li>
                </ul>
            </div>

            <!-- Características -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">💡 Características implementadas:</h3>
                <ul class="list-disc list-inside text-blue-700 space-y-1">
                    <li>Datos dinámicos desde el controlador</li>
                    <li>Iconos personalizados por elemento</li>
                    <li>Configuración flexible de comportamiento</li>
                    <li>Múltiples variantes de estilo</li>
                    <li>Headers personalizables con gradientes</li>
                    <li>Control programático via JavaScript</li>
                    <li><strong>Esquemas de colores de Tailwind</strong></li>
                    <li>Presets de colores predefinidos</li>
                    <li>Colores personalizables por componente</li>
                    <li><strong>Bordes redondeados en la parte superior</strong></li>
                    <li><strong>Colores de texto personalizables en headers</strong></li>
                    <li><strong>Modo oscuro con mejor legibilidad</strong></li>
                    <li><strong>Datos y configuración en formato JSON</strong></li>
                    <li><strong>Uso universal sin controladores</strong></li>
                    <li><strong>Sistema simple de bordes personalizables</strong></li>
                    <li><strong>Control total sobre cada borde</strong></li>
                </ul>
            </div>

            <!-- Código de ejemplo -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">💻 Código de ejemplo:</h3>
                <div class="bg-gray-900 text-green-400 p-4 rounded-lg text-sm font-mono overflow-x-auto">
                    <div class="mb-2 text-yellow-400">// En el Controller</div>
                    <div>$faqData = [</div>
                    <div class="ml-4">[</div>
                    <div class="ml-8">'id' => 'faq-1',</div>
                    <div class="ml-8">'title' => '¿Pregunta?',</div>
                    <div class="ml-8">'content' => 'Respuesta...',</div>
                    <div class="ml-8">'icon' => '&lt;svg&gt;...&lt;/svg&gt;', // Icono al lado del título</div>
                    <div class="ml-8">'iconPosition' => 'left' // left o right</div>
                    <div class="ml-4">]</div>
                    <div>];</div>
                    <div class="mt-2 mb-2 text-yellow-400">// En la Vista - Método 1: Con config</div>
                    <div>&lt;x-accordion</div>
                    <div class="ml-4">:data="$faqData"</div>
                    <div class="ml-4">:config="$accordionConfigs['faq']"</div>
                    <div class="ml-4">title="Preguntas Frecuentes"</div>
                    <div>/&gt;</div>
                    <div class="mt-2 mb-2 text-yellow-400">// En la Vista - Método 2: Directo</div>
                    <div>&lt;x-accordion</div>
                    <div class="ml-4">:data="$faqData"</div>
                    <div class="ml-4">:allow-multiple="false"</div>
                    <div class="ml-4">variant="default"</div>
                    <div class="ml-4">primary-color="blue-500"</div>
                    <div class="ml-4">:dark-mode="true"</div>
                    <div class="ml-4">:rounded-top="true"</div>
                    <div class="ml-4">header-text-color="text-white"</div>
                    <div class="ml-4">header-subtitle-color="text-gray-200"</div>
                    <div>/&gt;</div>
                </div>
            </div>

            <!-- Estructura de datos -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">🗄️ Estructura de Datos:</h3>
                <div class="bg-gray-900 text-green-400 p-4 rounded-lg text-sm font-mono overflow-x-auto">
                    <div class="text-yellow-400">// Estructura de cada elemento</div>
                    <div>[</div>
                    <div class="ml-4 text-blue-400">'id' => 'unique-id',</div>
                    <div class="ml-4 text-blue-400">'title' => 'Título del elemento',</div>
                    <div class="ml-4 text-blue-400">'content' => 'Contenido HTML',</div>
                    <div class="ml-4 text-blue-400">'icon' => '&lt;svg&gt;...&lt;/svg&gt;',</div>
                    <div class="ml-4 text-blue-400">'iconPosition' => 'left|right'</div>
                    <div>]</div>
                </div>
            </div>

            <!-- Configuración -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">⚙️ Opciones de Configuración:</h3>
                <div class="bg-gray-900 text-green-400 p-4 rounded-lg text-sm font-mono overflow-x-auto">
                    <div class="text-yellow-400">// Configuración del acordeón</div>
                    <div>[</div>
                    <div class="ml-4 text-blue-400">'allowMultiple' => true|false,</div>
                    <div class="ml-4 text-blue-400">'defaultOpen' => 'item-id',</div>
                    <div class="ml-4 text-blue-400">'variant' => 'default|bordered|minimal|card',</div>
                    <div class="ml-4 text-blue-400">'size' => 'sm|md|lg',</div>
                    <div class="ml-4 text-blue-400">'colorScheme' => 'gray|blue|green|red|yellow|purple|indigo|pink'</div>
                    <div>]</div>
                </div>
            </div>

            <!-- Esquemas de Colores -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">🎨 Esquemas de Colores Disponibles:</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-gray-500 rounded-lg mx-auto mb-2"></div>
                        <span class="text-sm text-blue-700">gray</span>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-blue-500 rounded-lg mx-auto mb-2"></div>
                        <span class="text-sm text-blue-700">blue</span>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-green-500 rounded-lg mx-auto mb-2"></div>
                        <span class="text-sm text-blue-700">green</span>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-red-500 rounded-lg mx-auto mb-2"></div>
                        <span class="text-sm text-blue-700">red</span>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-yellow-500 rounded-lg mx-auto mb-2"></div>
                        <span class="text-sm text-blue-700">yellow</span>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-purple-500 rounded-lg mx-auto mb-2"></div>
                        <span class="text-sm text-blue-700">purple</span>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-indigo-500 rounded-lg mx-auto mb-2"></div>
                        <span class="text-sm text-blue-700">indigo</span>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-pink-500 rounded-lg mx-auto mb-2"></div>
                        <span class="text-sm text-blue-700">pink</span>
                    </div>
                </div>
                <div class="bg-gray-900 text-green-400 p-4 rounded-lg text-sm font-mono overflow-x-auto">
                    <div class="text-yellow-400">// Uso de esquemas de colores</div>
                    <div>&lt;x-accordion</div>
                    <div class="ml-4">:data="$data"</div>
                    <div class="ml-4">color-scheme="blue"</div>
                    <div class="ml-4">variant="card"</div>
                    <div>/&gt;</div>
                </div>
            </div>

            <!-- Colores Directos y Modo Oscuro -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">🎨 Colores Directos y Modo Oscuro:</h3>
                <div class="bg-gray-900 text-green-400 p-4 rounded-lg text-sm font-mono overflow-x-auto">
                    <div class="text-yellow-400">// Usar cualquier color de Tailwind directamente</div>
                    <div>&lt;x-accordion</div>
                    <div class="ml-4">primary-color="emerald-500"</div>
                    <div class="ml-4">primary-color="orange-600"</div>
                    <div class="ml-4">primary-color="teal-400"</div>
                    <div>/&gt;</div>
                    <div class="mt-2 text-yellow-400">// Modo oscuro automático</div>
                    <div>&lt;x-accordion</div>
                    <div class="ml-4">:dark-mode="true"</div>
                    <div class="ml-4">color-scheme="indigo"</div>
                    <div class="ml-4">container-class="bg-gray-800"</div>
                    <div>/&gt;</div>
                </div>
            </div>

            <!-- Nuevas Opciones -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">🆕 Nuevas Opciones:</h3>
                <div class="bg-gray-900 text-green-400 p-4 rounded-lg text-sm font-mono overflow-x-auto">
                    <div class="text-yellow-400">// Bordes redondeados en la parte superior</div>
                    <div>&lt;x-accordion</div>
                    <div class="ml-4">:rounded-top="true"</div>
                    <div>/&gt;</div>
                    <div class="mt-2 text-yellow-400">// Colores de texto personalizados en header</div>
                    <div>&lt;x-accordion</div>
                    <div class="ml-4">header-text-color="text-white"</div>
                    <div class="ml-4">header-subtitle-color="text-gray-200"</div>
                    <div>/&gt;</div>
                    <div class="mt-2 text-yellow-400">// Modo oscuro con mejor legibilidad</div>
                    <div>&lt;x-accordion</div>
                    <div class="ml-4">:dark-mode="true"</div>
                    <div class="ml-4">header-text-color="text-white"</div>
                    <div class="ml-4">header-subtitle-color="text-gray-200"</div>
                    <div>/&gt;</div>
                </div>
            </div>

            <!-- Uso con JSON -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">📄 Uso con Datos JSON:</h3>
                <div class="bg-gray-900 text-green-400 p-4 rounded-lg text-sm font-mono overflow-x-auto">
                    <div class="text-yellow-400">// Datos JSON</div>
                    <div>$jsonData = '[</div>
                    <div class="ml-4">{</div>
                    <div class="ml-8">"id": "item-1",</div>
                    <div class="ml-8">"title": "Mi Título",</div>
                    <div class="ml-8">"content": "Mi contenido",</div>
                    <div class="ml-8">"icon": "&lt;svg&gt;...&lt;/svg&gt;",</div>
                    <div class="ml-8">"iconPosition": "left"</div>
                    <div class="ml-4">}</div>
                    <div>]';</div>
                    <div class="mt-2 text-yellow-400">// Configuración JSON</div>
                    <div>$jsonConfig = '{</div>
                    <div class="ml-4">"allowMultiple": true,</div>
                    <div class="ml-4">"variant": "card",</div>
                    <div class="ml-4">"colorScheme": "blue",</div>
                    <div class="ml-4">"darkMode": false,</div>
                    <div class="ml-4">"roundedTop": true,</div>
                    <div class="ml-4">"title": "Mi Acordeón",</div>
                    <div class="ml-4">"subtitle": "Con datos JSON"</div>
                    <div>}';</div>
                    <div class="mt-2 text-yellow-400">// Uso en la vista</div>
                    <div>&lt;x-accordion</div>
                    <div class="ml-4">:json-data="$jsonData"</div>
                    <div class="ml-4">:json-config="$jsonConfig"</div>
                    <div>/&gt;</div>
                </div>
            </div>

            <!-- Ventajas del JSON -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">🚀 Ventajas del Uso con JSON:</h3>
                <ul class="list-disc list-inside text-blue-700 space-y-1">
                    <li><strong>Universal:</strong> Funciona sin controladores Laravel</li>
                    <li><strong>Flexible:</strong> Datos desde APIs, archivos, base de datos</li>
                    <li><strong>Portable:</strong> Fácil de mover entre proyectos</li>
                    <li><strong>Dinámico:</strong> Datos que cambian en tiempo real</li>
                    <li><strong>Estándar:</strong> Formato JSON ampliamente soportado</li>
                    <li><strong>Configurable:</strong> Toda la configuración en un solo lugar</li>
                </ul>
            </div>

            <!-- Sistema de Bordes Personalizables -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">🔧 Sistema de Bordes Personalizables:</h3>
                <div class="bg-gray-900 text-green-400 p-4 rounded-lg text-sm font-mono overflow-x-auto">
                    <div class="text-yellow-400">// Variantes estándar predeterminadas</div>
                    <div>&lt;x-accordion</div>
                    <div class="ml-4">border-variant="default" // default, soft, defined, none</div>
                    <div>/&gt;</div>
                    <div class="mt-2 text-yellow-400">// O control específico de cada borde</div>
                    <div>&lt;x-accordion</div>
                    <div class="ml-4">border-variant="custom"</div>
                    <div class="ml-4">container-border="border border-gray-200"</div>
                    <div class="ml-4">header-border="border-b border-gray-200"</div>
                    <div class="ml-4">item-border="border-b border-gray-100"</div>
                    <div class="ml-4">item-border-first="border-t-0"</div>
                    <div class="ml-4">item-border-last="border-b-0"</div>
                    <div>/&gt;</div>
                    <div class="mt-2 text-yellow-400">// Variantes disponibles:</div>
                    <div class="ml-4">// default: Bordes normales</div>
                    <div class="ml-4">// soft: Bordes muy sutiles</div>
                    <div class="ml-4">// defined: Bordes marcados</div>
                    <div class="ml-4">// none: Sin bordes</div>
                    <div class="ml-4">// custom: Control total</div>
                </div>
            </div>

            <!-- Ventajas del Sistema de Bordes -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">🎯 Ventajas del Sistema de Bordes:</h3>
                <ul class="list-disc list-inside text-blue-700 space-y-1">
                    <li><strong>Estándar:</strong> 4 variantes predeterminadas listas para usar</li>
                    <li><strong>Flexible:</strong> Posibilidad de sobrescribir con control total</li>
                    <li><strong>Simple:</strong> Una sola propiedad para variantes estándar</li>
                    <li><strong>Personalizable:</strong> Control específico de cada borde cuando se necesita</li>
                    <li><strong>Predecible:</strong> Comportamiento consistente y predecible</li>
                    <li><strong>Escalable:</strong> Fácil de mantener y extender</li>
                </ul>
            </div>

            <!-- Próximos pasos -->
            <div>
                <h3 class="font-semibold text-blue-800 mb-3">🚀 Próximos pasos:</h3>
                <ul class="list-disc list-inside text-blue-700 space-y-1">
                    <li>Integración con base de datos (Eloquent)</li>
                    <li>Filtros y búsqueda en acordeones</li>
                    <li>Animaciones personalizadas</li>
                    <li>Exportación de contenido</li>
                    <li>Acordeones anidados</li>
                </ul>
            </div>
        </div>
    </div>
</div>
