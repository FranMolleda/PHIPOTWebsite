# Phi-Pot WooCommerce - Documentación del Proyecto

## 📋 Información General

**Nombre del Proyecto:** Phi-Pot WooCommerce  
**URL:** http://phi-pot.com  
**Autor:** L.G.R.  
**Stack Tecnológico:** WordPress, PHP 8+, Astra Theme, Spectra, WooCommerce  
**Versión del Tema Child:** 1.0.1  

## 🎯 Descripción del Proyecto

Phi-Pot es una tienda online especializada en la venta de módulos PHI-POT, un sistema de cultivo innovador. El proyecto está construido sobre WordPress con WooCommerce como plataforma de e-commerce, utilizando el tema Astra con personalizaciones específicas.

## 🏗️ Arquitectura del Proyecto

### Estructura de Directorios

```
wp-content/
├── themes/
│   ├── astra/                    # Tema padre (NO EDITAR)
│   └── astra-child/              # Tema hijo con personalizaciones
├── plugins/                      # Plugins instalados
├── uploads/                      # Archivos multimedia
├── cache/                        # Caché del sitio
└── languages/                    # Archivos de traducción
```

## 🎨 Tema y Personalizaciones

### Tema Principal: Astra Child

**Ubicación:** `themes/astra-child/`

#### Archivos Principales:
- `style.css` - Estilos personalizados
- `functions.php` - Funcionalidades personalizadas
- `screenshot.jpg` - Captura del tema

#### Personalizaciones CSS Implementadas:

1. **Menú de Lenguaje**
   - Colores específicos para header transparente
   - Estilos para menú móvil

2. **Menú del Carrito**
   - Colores diferenciados para header transparente vs normal

3. **Formato de Productos**
   - Estilos para galería de productos
   - Formato del resumen de compra en checkout
   - Responsive design para diferentes dispositivos

4. **Media Queries Responsive**
   - Smartphones (≤320px)
   - Tablets (481px - 960px)
   - Desktop (≥961px)

#### Funcionalidades PHP Implementadas:

1. **Gestión del Carrito**
   - Eliminación de notificaciones "producto añadido al carrito"
   - Actualización automática del carrito al cambiar cantidades

2. **Personalización del Checkout**
   - Checkbox obligatorio para política de privacidad
   - Nota informativa sobre Stabilization Base

3. **Integración con ChinaDivision**
   - Desactivación automática para pedidos a España
   - Control de sincronización de pedidos

## 🔌 Plugins Instalados

### Plugins Core de WooCommerce

1. **WooCommerce** (v10.0.4)
   - Plataforma principal de e-commerce
   - Configuraciones de productos, carrito y checkout

2. **WooCommerce Stripe Gateway** (v9.7.0)
   - Procesamiento de pagos con tarjeta
   - Soporte para Apple Pay, Google Pay, etc.

3. **WooCommerce PayPal Payments** (v1.4.21)
   - Integración con PayPal
   - Procesamiento de pagos alternativos

### Plugins de Marketing y Analytics

4. **Facebook for WooCommerce** (v3.5.4)
   - Integración con Facebook Ads
   - Sincronización de catálogo de productos
   - Tracking de conversiones

5. **Pinterest for WooCommerce** (v1.4.21)
   - Integración con Pinterest
   - Pin de productos
   - Tracking de conversiones

6. **Google Tag Manager** (duracelltomi)
   - Tracking y analytics
   - Gestión de etiquetas

### Plugins de Logística y Envíos

7. **SEUR Oficial** (v2.2.26)
   - Método de envío SEUR
   - Gestión de envíos nacionales e internacionales

8. **ChinaDivision OrderFulfillment** (v2.4)
   - Fulfillment automatizado
   - Sincronización de pedidos (excepto España)

9. **Weight Based Shipping** (v5.5.4)
   - Cálculo de envíos por peso
   - Configuración de tarifas

### Plugins de Funcionalidad

10. **TranslatePress Multilingual** (v3.0.0)
    - Traducción del sitio
    - Soporte multiidioma

11. **Spectra (Ultimate Addons for Gutenberg)** (v2.19.11)
    - Bloques adicionales para Gutenberg
    - Funcionalidades extendidas

12. **WPForms Lite**
    - Formularios de contacto
    - Formularios de suscripción

### Plugins de Optimización

13. **Swift Performance Lite**
    - Optimización de rendimiento
    - Caché y compresión

14. **Yoast SEO** (WordPress SEO)
    - Optimización SEO
    - Meta tags y sitemaps

15. **UpdraftPlus**
    - Backups automáticos
    - Restauración del sitio

### Plugins de Utilidades

16. **Bug Monitor**
    - Monitoreo de errores
    - Debugging

17. **Enable Media Replace**
    - Reemplazo de archivos multimedia
    - Gestión de imágenes

18. **Duplicate Page**
    - Duplicación de páginas
    - Clonado de contenido

19. **IQ Block Country**
    - Bloqueo por países
    - Control de acceso geográfico

20. **WP Mail SMTP**
    - Configuración de correo SMTP
    - Envío de emails

## ⚙️ Configuraciones Específicas

### WooCommerce

#### Productos
- **Tipo de producto principal:** PHI-POT modules
- **Sistema de reservas:** Implementado
- **Notas de compra:** Configuradas para mostrar información específica

#### Carrito y Checkout
- **Actualización automática:** Implementada
- **Política de privacidad:** Checkbox obligatorio
- **Notas informativas:** Sobre Stabilization Base

#### Envíos
- **SEUR:** Configurado para envíos nacionales
- **ChinaDivision:** Activo para envíos internacionales (excepto España)
- **Weight Based Shipping:** Configurado por peso

### Integraciones de Marketing

#### Facebook
- Catálogo sincronizado
- Pixel de conversión instalado
- Tracking de eventos

#### Pinterest
- Catálogo sincronizado
- Botones de Pin implementados
- Tracking de conversiones

### Optimización

#### Rendimiento
- Swift Performance configurado
- Caché activado
- Compresión de archivos

#### SEO
- Yoast SEO configurado
- Meta tags optimizados
- Sitemap generado

## 🚀 Instalación y Configuración

### Requisitos del Sistema

- **PHP:** 8.0 o superior
- **WordPress:** 6.7 o superior
- **MySQL:** 5.7 o superior
- **WooCommerce:** 9.8 o superior

### Pasos de Instalación

1. **Clonar el repositorio**
   ```bash
   git clone [URL_DEL_REPOSITORIO]
   cd PHIPOTWebsite
   ```

2. **Configurar base de datos**
   - Crear base de datos MySQL
   - Importar backup desde `updraft/`

3. **Configurar WordPress**
   - Actualizar `wp-config.php` con credenciales de BD
   - Configurar URLs del sitio

4. **Activar tema y plugins**
   - Activar tema Astra Child
   - Activar todos los plugins necesarios

5. **Configurar plugins**
   - Configurar WooCommerce
   - Configurar métodos de pago (Stripe, PayPal)
   - Configurar envíos (SEUR, ChinaDivision)
   - Configurar integraciones de marketing

## 🔧 Desarrollo y Mantenimiento

### Reglas de Desarrollo

⚠️ **IMPORTANTE:** 
- **NO editar plugins de terceros**
- **NO tocar core de WordPress ni WooCommerce**
- **Todo el código custom debe ir en astra-child o plugin propio**

### Estructura de Código Personalizado

#### Tema Child (`themes/astra-child/`)

**functions.php:**
- Hooks de WooCommerce para checkout, carrito y PDP
- Personalizaciones de funcionalidad
- Integraciones específicas

**style.css:**
- Estilos personalizados
- Media queries responsive
- Overrides de estilos del tema padre

### Hooks y Filtros Utilizados

```php
// Carrito
add_filter('wc_add_to_cart_message_html', '__return_null');
add_action('woocommerce_after_cart_table', 'ts_cart_before_page_custom');

// Checkout
add_action('woocommerce_review_order_before_submit', 'phipot_add_privacy_policy_checkbox');
add_action('woocommerce_checkout_process', 'phipot_validate_privacy_policy_checkbox');

// Pedidos
add_action('woocommerce_new_order', 'stop_chinadivision_for_spain', 5, 2);
add_action('woocommerce_update_order', 'stop_chinadivision_for_spain', 5, 2);
```

### Personalizaciones de Productos

- **Sistema de reservas:** Implementado
- **Notas de compra:** Configuradas
- **Galería personalizada:** Estilos específicos
- **Responsive design:** Adaptado para móviles

## 📱 Responsive Design

### Breakpoints Implementados

```css
/* Smartphones */
@media (max-width: 319px) { }
@media (min-width: 320px) { }

/* Tablets */
@media (min-width: 481px) { }
@media (min-width: 641px) { }
@media (min-width: 961px) { }

/* Desktop */
@media (min-width: 1025px) { }
@media (min-width: 1281px) { }
```

### Adaptaciones Específicas

- **Títulos de productos:** Diferentes tamaños según dispositivo
- **Texto de contenido:** Line-height adaptativo
- **Menús:** Comportamiento específico para móviles
- **Carrito:** Optimizado para touch

## 🔒 Seguridad y Privacidad

### Implementaciones de Seguridad

1. **Política de Privacidad**
   - Checkbox obligatorio en checkout
   - Enlace a política de privacidad

2. **Control de Acceso**
   - IQ Block Country configurado
   - Restricciones geográficas

3. **Monitoreo**
   - Bug Monitor activo
   - Logs de errores

### Cumplimiento Legal

- **GDPR:** Política de privacidad implementada
- **Cookies:** Gestión a través de plugins
- **Datos de usuarios:** Protegidos según normativa

## 📊 Analytics y Tracking

### Herramientas Implementadas

1. **Google Tag Manager**
   - Tracking universal
   - Eventos personalizados

2. **Facebook Pixel**
   - Conversiones de Facebook Ads
   - Retargeting

3. **Pinterest Tag**
   - Conversiones de Pinterest
   - Analytics de Pins

### Métricas Clave

- **Conversiones:** Trackeadas por fuente
- **Carrito abandonado:** Monitoreado
- **Productos más vendidos:** Analizados

## 🚚 Logística y Envíos

### Métodos de Envío Configurados

1. **SEUR (España)**
   - Envíos nacionales
   - Tarifas por peso/volumen

2. **ChinaDivision (Internacional)**
   - Fulfillment automatizado
   - Excluido para España

3. **Weight Based Shipping**
   - Cálculo automático por peso
   - Tarifas escalonadas

### Configuración de Productos

- **Peso:** Configurado para cada producto
- **Dimensiones:** Especificadas
- **Categorías de envío:** Definidas

## 🔄 Backups y Mantenimiento

### Sistema de Backups

**UpdraftPlus configurado:**
- Backups automáticos diarios
- Almacenamiento en múltiples ubicaciones
- Restauración automática

**Ubicación de backups:** `updraft/`

### Mantenimiento Regular

1. **Actualizaciones**
   - WordPress core
   - Plugins
   - Tema Astra

2. **Monitoreo**
   - Logs de errores
   - Rendimiento del sitio
   - Seguridad

3. **Optimización**
   - Limpieza de caché
   - Optimización de base de datos
   - Compresión de imágenes

## 🐛 Debugging y Troubleshooting

### Herramientas de Debug

1. **Bug Monitor**
   - Captura de errores PHP
   - Logs detallados

2. **WooCommerce Logs**
   - Ubicación: `uploads/wc-logs/`
   - Errores de pago y envío

3. **WordPress Debug**
   - `WP_DEBUG` configurado
   - Logs en archivos específicos

### Problemas Comunes

1. **ChinaDivision no sincroniza pedidos a España**
   - **Solución:** Comportamiento intencional implementado

2. **Carrito no se actualiza automáticamente**
   - **Verificar:** JavaScript habilitado
   - **Revisar:** Console de errores

3. **Estilos no se aplican**
   - **Verificar:** Tema child activo
   - **Limpiar:** Caché del sitio

## 📞 Soporte y Contacto

### Información del Proyecto

- **Desarrollador:** L.G.R.
- **Sitio web:** http://phi-pot.com
- **Email:** [EMAIL_DE_CONTACTO]

### Recursos Útiles

- **Documentación WooCommerce:** https://woocommerce.com/documentation/
- **Documentación Astra:** https://wpastra.com/docs/
- **Documentación Spectra:** https://wpspectra.com/docs/

## 📝 Changelog

### Versión 1.0.1 (Actual)
- Implementación de sistema de reservas
- Integración con ChinaDivision
- Personalizaciones de checkout
- Responsive design optimizado

### Próximas Versiones
- [ ] Mejoras en UX del carrito
- [ ] Integración con más métodos de pago
- [ ] Optimizaciones de rendimiento
- [ ] Nuevas funcionalidades de marketing

---

**Nota:** Este documento debe mantenerse actualizado con cada cambio significativo en el proyecto. Para cualquier duda o modificación, contactar con el equipo de desarrollo.