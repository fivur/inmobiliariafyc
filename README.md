# 🏠 F&C Cobranzas e Inmobiliaria - Sistema Inmobiliario

[![Laravel](https://img.shields.io/badge/Laravel-10.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.1+-blue.svg)](https://php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple.svg)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-Proprietary-yellow.svg)]()

Sistema web completo para la gestión de propiedades inmobiliarias en el Quindío, Colombia. Desarrollado con Laravel y enfocado en venta directa sin intermediarios.

## 📋 Tabla de Contenidos

- [Características](#-características)
- [Tecnologías](#-tecnologías)
- [Instalación](#-instalación)
- [Configuración](#-configuración)
- [Estructura del Proyecto](#-estructura-del-proyecto)
- [Funcionalidades](#-funcionalidades)
- [API y Rutas](#-api-y-rutas)
- [Base de Datos](#-base-de-datos)
- [Documentación](#-documentación)
- [Contribución](#-contribución)
- [Autor](#-autor)

## ✨ Características

### 🏘️ Gestión de Propiedades
- **Tipos de Propiedades**: Casas, apartamentos, fincas, lotes, locales comerciales
- **Modalidades**: Venta y arriendo
- **Filtros Avanzados**: Por ubicación, precio, características, tipo
- **Propiedades Destacadas**: Sistema de promoción temporal
- **Galería de Imágenes**: Múltiples fotos por propiedad
- **Fichas Técnicas PDF**: Generación automática con logo corporativo

### 🌍 Cobertura Geográfica
- **12 Municipios del Quindío**: Armenia, Calarcá, Montenegro, Circasia, etc.
- **Barrios por Comunas**: Sistema detallado para Armenia (8 comunas)
- **Geolocalización**: Integración con mapas y ubicaciones precisas

### 👥 Gestión de Usuarios
- **Panel Administrativo**: Dashboard completo para administradores
- **Consignación Pública**: Formulario para que propietarios publiquen
- **Sistema de Citas**: Agendamiento de visitas
- **Autenticación**: Login seguro con Laravel Sanctum

### 📊 Herramientas Especializadas
- **Calculadora Notarial**: Cálculo automático de gastos de escrituración
- **Redes Sociales**: Integración con Facebook, Instagram, TikTok, YouTube
- **SEO Optimizado**: Meta tags, structured data, sitemap
- **Responsive Design**: Adaptable a todos los dispositivos

## 🛠️ Tecnologías

### Backend
- **Laravel 10.x** - Framework PHP
- **PHP 8.1+** - Lenguaje de programación
- **MySQL 8.0** - Base de datos
- **DomPDF** - Generación de PDFs

### Frontend
- **Bootstrap 5.3** - Framework CSS
- **Font Awesome 6.0** - Iconografía
- **JavaScript ES6** - Interactividad
- **Blade Templates** - Motor de plantillas

### Herramientas
- **Composer** - Gestor de dependencias PHP
- **NPM** - Gestor de paquetes JavaScript
- **Git** - Control de versiones
- **Laragon/XAMPP** - Entorno de desarrollo

## 🚀 Instalación

### Prerrequisitos
```bash
- PHP >= 8.1
- Composer
- MySQL >= 8.0
- Node.js >= 16.x
- Git
```

### Pasos de Instalación

1. **Clonar el repositorio**
```bash
git clone https://github.com/tu-usuario/venta-directa-quindio.git
cd venta-directa-quindio
```

2. **Instalar dependencias PHP**
```bash
composer install
```

3. **Instalar dependencias JavaScript**
```bash
npm install
npm run build
```

4. **Configurar variables de entorno**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configurar base de datos**
```bash
# Editar .env con tus credenciales de BD
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=venta_directa_quindio
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
```

6. **Ejecutar migraciones**
```bash
php artisan migrate
php artisan db:seed
```

7. **Configurar almacenamiento**
```bash
php artisan storage:link
```

8. **Iniciar servidor**
```bash
php artisan serve
```

## ⚙️ Configuración

### Variables de Entorno Importantes

```env
# Aplicación
APP_NAME="F&C Cobranzas e Inmobiliaria"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tu-dominio.com

# Base de Datos
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=venta_directa_quindio

# Email (para notificaciones)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu-email@gmail.com
MAIL_PASSWORD=tu-password

# Redes Sociales (configurables desde admin)
FACEBOOK_URL=
INSTAGRAM_URL=
TIKTOK_URL=
YOUTUBE_URL=
WHATSAPP_NUMBER=573164088777
```

## 📁 Estructura del Proyecto

```
venta-directa-quindio/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/              # Controladores del panel admin
│   │   │   ├── PropertyController.php
│   │   │   ├── AppointmentController.php
│   │   │   ├── ClientPropertyController.php
│   │   │   └── SocialMediaController.php
│   │   ├── PublicPropertyController.php
│   │   └── ClientPropertyController.php
│   ├── Models/
│   │   ├── Property.php        # Modelo principal de propiedades
│   │   ├── ClientProperty.php  # Propiedades de clientes
│   │   ├── Appointment.php     # Sistema de citas
│   │   └── SocialMediaSetting.php
│   └── ...
├── database/
│   ├── migrations/             # Migraciones de BD
│   └── seeders/               # Datos iniciales
├── public/
│   ├── images/                # Imágenes del sitio
│   │   ├── logo.png.png
│   │   ├── banner 1.jpg
│   │   ├── propiedades en venta.jpg
│   │   └── propiedades en arriendo.jpg
│   └── js/
│       └── neighborhoods.js   # Sistema de barrios
├── resources/
│   ├── views/
│   │   ├── admin/             # Vistas del panel admin
│   │   ├── public/            # Vistas públicas
│   │   ├── layouts/           # Plantillas base
│   │   └── components/        # Componentes reutilizables
│   └── ...
├── routes/
│   └── web.php               # Definición de rutas
└── ...
```

## 🎯 Funcionalidades Completas

### Panel Administrativo (`/admin`)
- **Dashboard**: Estadísticas y accesos rápidos a todas las secciones
- **Gestión de Propiedades**: CRUD completo con 8 tipos de propiedades
  - Formularios dinámicos según tipo (casa, apartamento, finca, lote, etc.)
  - Manejo de multimedia: hasta 20 imágenes, videos, planos, documentos
  - Precios diferenciados para venta y arriendo
  - Campos específicos por tipo de propiedad (más de 50 campos)
- **Sistema de Consultas**: Gestión completa de leads de clientes
  - Estados de seguimiento (pendiente, leída, respondida)
  - Contacto directo por WhatsApp y email
  - Información completa del cliente interesado
- **Propiedades de Clientes**: Aprobación y gestión de consignaciones
- **Mi Perfil**: Gestión segura de credenciales de administrador
- **Generación de PDFs**: Fichas técnicas profesionales con logo

### Sitio Público Optimizado
- **Página de Inicio**: 
  - Propiedades destacadas con rotación cada 3 días
  - Secciones diferenciadas para venta y arriendo
  - Calculadora de gastos notariales integrada
- **Catálogo de Propiedades**: 
  - Filtros avanzados por ciudad, precio, habitaciones, baños
  - Búsqueda por texto en título, descripción y ubicación
  - Paginación optimizada con 12 propiedades por página
- **Páginas Especializadas**: 
  - `/propiedades-venta`: Solo propiedades en venta
  - `/propiedades-arriendo`: Solo propiedades en arriendo
  - Filtros específicos para cada modalidad
- **Detalle de Propiedad**:
  - Galería de imágenes con carousel
  - Videos integrados con controles nativos
  - Imágenes panorámicas con modal de pantalla completa
  - Planos descargables (PDF) y visualizables (imágenes)
  - Formulario de contacto con validación completa
  - Propiedades similares automáticas

### Características Técnicas Avanzadas
- **SEO Optimizado**: Meta tags dinámicos, structured data, URLs amigables
- **Responsive Design**: Bootstrap 5.3 con diseño mobile-first
- **Multimedia Avanzado**: Soporte para múltiples formatos con optimización
- **Seguridad Robusta**: Validaciones, sanitización, CSRF protection, autenticación segura
- **Performance Optimizada**: Cache, consultas optimizadas, preload de recursos

## 🛣️ API y Rutas

### Rutas Públicas
```php
// Página principal
GET / -> PublicPropertyController@index

// Propiedades
GET /propiedades -> PublicPropertyController@index
GET /propiedades-venta -> PublicPropertyController@sale
GET /propiedades-arriendo -> PublicPropertyController@rent
GET /propiedades/{id} -> PublicPropertyController@show

// Consignación
GET /publicar-propiedad -> ClientPropertyController@create
POST /publicar-propiedad -> ClientPropertyController@store

// Páginas informativas
GET /nosotros -> PublicPropertyController@about
GET /servicios -> PublicPropertyController@services
GET /contacto -> PublicPropertyController@contact
```

### Rutas Administrativas (`/admin`)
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

// Redes sociales
GET /admin/social-media -> SocialMediaController@index
PUT /admin/social-media -> SocialMediaController@update
```

## 🗄️ Base de Datos

### Tablas Principales

#### `properties`
```sql
- id (PK)
- title VARCHAR(255)
- description TEXT
- location VARCHAR(255)
- neighborhood VARCHAR(255)
- type ENUM('casa','apartamento','finca','lote','local')
- modality ENUM('venta','arriendo')
- price DECIMAL(15,2)
- bedrooms INT
- bathrooms INT
- area DECIMAL(10,2)
- lot_area DECIMAL(10,2)
- total_area DECIMAL(10,2)
- stratum INT
- construction_year INT
- floor_type VARCHAR(100)
- admin_fee DECIMAL(10,2)
- taxes DECIMAL(12,2)
- status BOOLEAN
- featured BOOLEAN
- featured_until TIMESTAMP
- images JSON
- created_at TIMESTAMP
- updated_at TIMESTAMP
```

#### `client_properties`
```sql
- id (PK)
- owner_name VARCHAR(255)
- owner_phone VARCHAR(20)
- owner_email VARCHAR(255)
- owner_id_number VARCHAR(20)
- owner_address TEXT
- [campos de propiedad similares a properties]
- status ENUM('pending','approved','rejected')
- admin_notes TEXT
- created_at TIMESTAMP
- updated_at TIMESTAMP
```

#### `appointments`
```sql
- id (PK)
- property_id (FK)
- client_name VARCHAR(255)
- client_phone VARCHAR(20)
- client_email VARCHAR(255)
- appointment_date DATETIME
- notes TEXT
- status ENUM('pending','confirmed','completed','cancelled')
- created_at TIMESTAMP
- updated_at TIMESTAMP
```

#### `social_media_settings`
```sql
- id (PK)
- facebook_url VARCHAR(255)
- instagram_url VARCHAR(255)
- tiktok_url VARCHAR(255)
- youtube_url VARCHAR(255)
- whatsapp_number VARCHAR(20)
- show_on_properties BOOLEAN
- auto_share_properties BOOLEAN
- created_at TIMESTAMP
- updated_at TIMESTAMP
```

## 📚 Documentación

### Controladores Documentados
- **PublicPropertyController**: Gestión pública de propiedades
- **Admin/PropertyController**: Administración de propiedades
- **Admin/SocialMediaController**: Configuración de redes sociales
- **ClientPropertyController**: Consignación de propiedades

### Modelos Documentados
- **Property**: Modelo principal con relaciones y scopes
- **ClientProperty**: Propiedades consignadas por clientes
- **SocialMediaSetting**: Configuración de redes sociales

### Funciones JavaScript
- **neighborhoods.js**: Sistema dinámico de barrios por ciudad
- **price-formatter.js**: Formateo automático de precios con puntos de miles
- **calculator.js**: Calculadora de gastos notariales

## 🤝 Contribución

### Estándares de Código
- **PSR-12**: Estándar de codificación PHP
- **DocBlocks**: Documentación completa de métodos y clases
- **Nombres descriptivos**: Variables y funciones autoexplicativas
- **Comentarios**: Explicaciones en código complejo

### Proceso de Contribución
1. Fork del repositorio
2. Crear rama feature (`git checkout -b feature/nueva-funcionalidad`)
3. Commit con mensajes descriptivos
4. Push a la rama (`git push origin feature/nueva-funcionalidad`)
5. Crear Pull Request

## 👨‍💻 Autor

**Faiver Clavijo**
- **Profesión**: Ingeniero de Sistemas
- **Email**: [faiver@example.com](mailto:faiver@example.com)
- **LinkedIn**: [linkedin.com/in/faiver-clavijo](https://linkedin.com/in/faiver-clavijo)
- **GitHub**: [github.com/faiver-clavijo](https://github.com/faiver-clavijo)

### Especialidades
- Desarrollo Full Stack con Laravel
- Sistemas Inmobiliarios
- Optimización SEO
- Diseño Responsive
- Integración de APIs

---

## 📄 Licencia

Este proyecto es propiedad de **F&C Cobranzas e Inmobiliaria** y está protegido por derechos de autor. 

**© 2024 F&C Cobranzas e Inmobiliaria. Todos los derechos reservados.**

Desarrollado por: **Faiver Clavijo, Ingeniero de Sistemas**

---

## 📞 Soporte

Para soporte técnico o consultas sobre el sistema:

- **Teléfono**: +57 3164088777
- **Email**: inmobiliaria@fccobranzaseinmobiliaria-sas.com
- **Sitio Web**: [fccobranzaseinmobiliaria-sas.com](https://fccobranzaseinmobiliaria-sas.com)

---

*Sistema desarrollado con ❤️ para el sector inmobiliario del Quindío, Colombia*