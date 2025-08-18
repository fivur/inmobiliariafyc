# 📚 Documentación Completa - FyC Venta Directa

## 🏗️ Arquitectura del Sistema

### **Estructura General**
```
FyC Venta Directa/
├── app/
│   ├── Http/Controllers/          # Controladores de la aplicación
│   │   ├── Admin/                 # Controladores del panel administrativo
│   │   ├── PublicPropertyController.php  # Controlador público de propiedades
│   │   └── ClientPropertyController.php  # Controlador de propiedades de clientes
│   ├── Models/                    # Modelos Eloquent
│   └── ...
├── resources/views/               # Vistas Blade
│   ├── layouts/                   # Plantillas base
│   ├── admin/                     # Vistas del panel administrativo
│   ├── public/                    # Vistas públicas del sitio
│   └── components/                # Componentes reutilizables
├── public/images/                 # Imágenes del sitio
├── routes/web.php                 # Definición de rutas
└── database/                      # Migraciones y seeders
```

---

## 🎨 Layouts (Plantillas Base)

### **1. Layout Administrativo (`layouts/admin.blade.php`)**

**Propósito**: Plantilla base para todas las páginas del panel administrativo.

**Características**:
- Sidebar responsivo con navegación principal
- Navbar superior con información del usuario
- Diseño Bootstrap 5.3 con gradiente verde corporativo
- Soporte para autenticación y roles

**Secciones Yield**:
- `@yield('title')` - Título de la página
- `@yield('content')` - Contenido principal
- `@yield('scripts')` - Scripts específicos de la página

**Navegación incluida**:
- Dashboard principal
- Gestión de propiedades (CRUD)
- Agenda de citas
- Estadísticas y SEO
- Propiedades de clientes
- Configuración de redes sociales
- Mensajes de WhatsApp

### **2. Layout Público (`layouts/public.blade.php`)**

**Propósito**: Plantilla base para todas las páginas públicas del sitio web.

**Características**:
- Navbar fijo con menú de navegación
- Footer completo con información de contacto
- SEO optimizado con meta tags dinámicos
- Widget de WhatsApp flotante
- Calculadora de gastos notariales
- Integración con redes sociales

**Secciones Yield**:
- `@yield('title')` - Título SEO optimizado
- `@yield('description')` - Meta descripción
- `@yield('keywords')` - Palabras clave
- `@yield('content')` - Contenido principal
- `@yield('scripts')` - Scripts adicionales

---

## 🏠 Vistas Públicas

### **1. Página de Inicio (`public/properties/index.blade.php`)**

**Funcionalidad**:
- Hero slider con 2 imágenes rotativas
- Formulario de búsqueda avanzada
- Sección de propiedades destacadas (2 propiedades)
- Propiedades en venta (3 propiedades rotativas)
- Propiedades en arriendo (3 propiedades rotativas)
- Sección de servicios jurídicos especializados
- Calculadora de gastos notariales

**Características técnicas**:
- Sistema de rotación automática cada 3 días
- Filtros por ciudad, tipo, precio y habitaciones
- SEO optimizado con structured data
- Responsive design completo

### **2. Página "Nosotros" (`public/about.blade.php`)**

**Funcionalidad**:
- Hero section con imagen de fondo personalizada
- Estadísticas de la empresa (años, clientes, respaldo legal)
- Misión y visión corporativa
- Valores diferenciadores
- Call to action para contacto

**Características**:
- Imagen "Nosotros.jpg" como fondo del banner
- Texto alineado a la izquierda para mejor composición
- Tarjetas con efectos hover
- Diseño profesional y corporativo

### **3. Página de Servicios (`public/services.blade.php`)**

**Funcionalidad**:
- Listado de servicios inmobiliarios
- Servicios jurídicos especializados
- Información de contacto
- Formularios de consulta

### **4. Página de Contacto (`public/contact.blade.php`)**

**Funcionalidad**:
- Formulario de contacto completo
- Información de ubicación y horarios
- Mapa integrado
- Enlaces a redes sociales

---

## 🔧 Panel Administrativo

### **1. Dashboard (`dashboard/index.blade.php`)**

**Funcionalidad**:
- Resumen general del sistema
- Accesos rápidos a funciones principales
- Estadísticas básicas
- Enlaces directos a secciones importantes

### **2. Gestión de Propiedades (`admin/properties/`)**

**Archivos**:
- `index.blade.php` - Listado de propiedades
- `create.blade.php` - Formulario de creación
- `edit.blade.php` - Formulario de edición
- `show.blade.php` - Vista detallada

**Funcionalidades**:
- CRUD completo de propiedades
- Generación de fichas técnicas en PDF
- Gestión de imágenes
- Sistema de propiedades destacadas
- Filtros y búsquedas avanzadas

### **3. Agenda de Citas (`admin/appointments/`)**

**Funcionalidad**:
- Gestión de citas con clientes
- Calendario de disponibilidad
- Estados de citas (pendiente, confirmada, completada)
- Notificaciones y recordatorios

### **4. Propiedades de Clientes (`admin/client-properties/`)**

**Funcionalidad**:
- Revisión de propiedades enviadas por clientes
- Sistema de aprobación/rechazo
- Conversión a propiedades oficiales
- Comunicación con propietarios

### **5. Mensajes WhatsApp (`admin/whatsapp-messages/`)**

**Archivos**:
- `index.blade.php` - Listado de mensajes
- `create.blade.php` - Crear nuevo mensaje
- `edit.blade.php` - Editar mensaje existente

**Funcionalidad**:
- Gestión completa de mensajes del chatbot
- Configuración por tipo de página
- Vista previa en tiempo real
- Sistema de activación/desactivación

---

## 🤖 Sistema de WhatsApp

### **Widget Flotante**

**Ubicación**: Integrado en `layouts/public.blade.php`

**Características**:
- Botón flotante siempre visible
- Chat widget con opciones contextuales
- Mensajes dinámicos según la página
- Integración con base de datos
- Fallback para errores de conexión

**Tipos de mensajes**:
- **General**: Para todas las páginas
- **Home**: Página de inicio
- **Sale**: Propiedades en venta
- **Rent**: Propiedades en arriendo
- **Property**: Detalle de propiedad específica
- **Publish**: Página de publicar propiedad

### **API de Mensajes**

**Endpoint**: `/api/whatsapp-messages`

**Parámetros**:
- `page_type` - Tipo de página actual
- `property_title` - Título de propiedad (opcional)

**Funcionalidad**:
- Carga mensajes dinámicamente
- Reemplaza placeholders automáticamente
- Maneja fallbacks para errores

---

## 🗄️ Base de Datos

### **Tablas Principales**

#### **properties**
```sql
- id (PK)
- title VARCHAR(255)           # Título de la propiedad
- description TEXT             # Descripción detallada
- location VARCHAR(255)        # Ciudad/ubicación
- neighborhood VARCHAR(255)    # Barrio específico
- type ENUM                    # Tipo de propiedad
- price DECIMAL(15,2)         # Precio
- bedrooms INT                # Número de habitaciones
- bathrooms INT               # Número de baños
- area DECIMAL(10,2)          # Área construida
- featured BOOLEAN            # Propiedad destacada
- status BOOLEAN              # Activa/inactiva
- created_at TIMESTAMP
- updated_at TIMESTAMP
```

#### **whatsapp_messages**
```sql
- id (PK)
- key VARCHAR(255) UNIQUE     # Identificador único
- page_type VARCHAR(50)       # Tipo de página
- button_text VARCHAR(100)    # Texto del botón
- message_text TEXT           # Mensaje de WhatsApp
- icon VARCHAR(10)            # Emoji/icono
- order INT                   # Orden de aparición
- active BOOLEAN              # Activo/inactivo
- created_at TIMESTAMP
- updated_at TIMESTAMP
```

#### **appointments**
```sql
- id (PK)
- property_id (FK)            # Propiedad relacionada
- client_name VARCHAR(255)    # Nombre del cliente
- client_phone VARCHAR(20)    # Teléfono
- client_email VARCHAR(255)   # Email
- appointment_date DATETIME   # Fecha de la cita
- status ENUM                 # Estado de la cita
- notes TEXT                  # Notas adicionales
- created_at TIMESTAMP
- updated_at TIMESTAMP
```

#### **client_properties**
```sql
- id (PK)
- owner_name VARCHAR(255)     # Nombre del propietario
- owner_phone VARCHAR(20)     # Teléfono
- owner_email VARCHAR(255)    # Email
- [campos de propiedad]       # Mismos campos que properties
- status ENUM                 # pending, approved, rejected
- admin_notes TEXT            # Notas del administrador
- created_at TIMESTAMP
- updated_at TIMESTAMP
```

---

## 🛣️ Rutas del Sistema

### **Rutas Públicas**
```php
// Página principal
GET / -> PublicPropertyController@index

// Propiedades
GET /propiedades -> PublicPropertyController@index
GET /propiedades-venta -> PublicPropertyController@sale
GET /propiedades-arriendo -> PublicPropertyController@rent
GET /propiedades/{id} -> PublicPropertyController@show

// Páginas informativas
GET /nosotros -> PublicPropertyController@about
GET /servicios -> PublicPropertyController@services
GET /contacto -> PublicPropertyController@contact

// Consignación de propiedades
GET /publicar-propiedad -> ClientPropertyController@create
POST /publicar-propiedad -> ClientPropertyController@store

// API WhatsApp
GET /api/whatsapp-messages -> WhatsAppMessageController@getMessages
```

### **Rutas Administrativas**
```php
// Dashboard
GET /admin/dashboard -> AdminController@index

// Propiedades
Resource /admin/properties -> PropertyController
GET /admin/properties/{id}/technical-sheet -> PropertyController@generateTechnicalSheet

// Citas
Resource /admin/appointments -> AppointmentController

// Propiedades de clientes
GET /admin/client-properties -> ClientPropertyController@index
POST /admin/client-properties/{id}/approve -> ClientPropertyController@approve

// Mensajes WhatsApp
Resource /admin/whatsapp-messages -> WhatsAppMessageController
POST /admin/whatsapp-messages/{id}/toggle -> WhatsAppMessageController@toggleActive

// Redes sociales
GET /admin/social-media -> SocialMediaController@index
PUT /admin/social-media -> SocialMediaController@update
```

---

## 🎯 Funcionalidades Especiales

### **1. Sistema de Rotación de Propiedades**

**Ubicación**: Modelo `Property.php`

**Método**: `scopeRotating()`

**Funcionalidad**:
- Rotación automática cada 3 días
- Algoritmo determinista basado en fecha
- Evita duplicados entre secciones
- Mantiene variedad en el contenido

### **2. Calculadora de Gastos Notariales**

**Ubicación**: `layouts/public.blade.php`

**Funcionalidad**:
- Cálculo de retención en la fuente (1%)
- Impuesto de registro (1%)
- Ganancia ocasional (10%)
- Honorarios notariales (tarifa escalonada)
- Derechos de inscripción (0.3%)
- Consideración de vivienda principal

### **3. Generación de PDFs**

**Ubicación**: `Admin/PropertyController.php`

**Método**: `generateTechnicalSheet()`

**Funcionalidad**:
- Fichas técnicas profesionales
- Logo corporativo incluido
- Información completa de la propiedad
- Formato A4 optimizado

### **4. Sistema de Propiedades Destacadas**

**Funcionalidad**:
- Marcado manual de propiedades
- Fecha límite de destacado
- Aparición prioritaria en inicio
- Gestión desde panel administrativo

---

## 🔒 Seguridad y Validaciones

### **Autenticación**
- Laravel Sanctum para API
- Middleware de autenticación en rutas admin
- Verificación de roles y permisos

### **Validaciones**
- Validación de formularios en servidor
- Sanitización de datos de entrada
- Protección CSRF en formularios
- Validación de archivos de imagen

### **Seguridad**
- Escape de datos en vistas Blade
- Protección contra XSS
- Validación de parámetros de URL
- Manejo seguro de archivos subidos

---

## 📱 Responsive Design

### **Breakpoints**
- **Mobile**: < 768px
- **Tablet**: 768px - 992px
- **Desktop**: > 992px

### **Adaptaciones**
- Menú hamburguesa en móviles
- Grids responsivos en todas las secciones
- Imágenes optimizadas por dispositivo
- Formularios adaptables

---

## 🚀 Optimizaciones

### **Performance**
- Lazy loading de imágenes
- Minificación de CSS/JS
- Compresión de imágenes
- Cache de consultas frecuentes

### **SEO**
- Meta tags dinámicos
- Structured data (JSON-LD)
- URLs amigables
- Sitemap automático
- Open Graph tags

---

## 🛠️ Mantenimiento

### **Logs**
- Logs de errores en `storage/logs/`
- Monitoreo de performance
- Tracking de errores 404

### **Backups**
- Backup automático de base de datos
- Respaldo de imágenes subidas
- Versionado de código con Git

### **Actualizaciones**
- Documentación de cambios
- Testing antes de deploy
- Rollback plan disponible

---

## 👨‍💻 Información del Desarrollador

**Desarrollado por**: Faiver Clavijo, Ingeniero de Sistemas  
**Empresa**: FyC Venta Directa  
**Versión**: 1.0.0  
**Fecha**: 2024  
**Tecnologías**: Laravel 10, PHP 8.1+, Bootstrap 5.3, MySQL 8.0

---

*Esta documentación cubre la funcionalidad completa del sistema FyC Venta Directa, incluyendo todas las vistas Blade, controladores, modelos y funcionalidades especiales implementadas.*