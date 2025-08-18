# 📖 Manual de Administración - Venta Directa Quindío

## 🎯 Guía para Modificar Contenido e Imágenes

### 📁 **ESTRUCTURA DE ARCHIVOS IMPORTANTES**

```
inmobiliariafyc/
├── public/
│   └── images/                    # 🖼️ IMÁGENES PRINCIPALES
│       ├── logo.png              # Logo del sitio
│       ├── banner 1.jpg          # Banner principal página inicio
│       ├── propiedades en venta.jpg    # Banner página venta
│       ├── propiedades en arriendo.jpg # Banner página arriendo
│       └── Contacto.jpg          # Banner página contacto
│
├── resources/views/
│   ├── layouts/
│   │   └── public.blade.php      # 📄 LAYOUT PRINCIPAL (footer, header)
│   │
│   └── public/                   # 📄 PÁGINAS PÚBLICAS
│       ├── properties/
│       │   └── index.blade.php   # Página de inicio
│       ├── contact.blade.php     # Página de contacto
│       ├── about.blade.php       # Página nosotros
│       ├── services.blade.php    # Página servicios
│       └── cities/
│           └── show.blade.php    # Páginas de ciudades
```

---

## 🖼️ **CÓMO CAMBIAR IMÁGENES**

### **1. Imágenes de Banners Principales**

**📍 Ubicación:** `public/images/`

| Archivo | Página | Tamaño Recomendado |
|---------|--------|-------------------|
| `banner 1.jpg` | Página de inicio | 1920x800px |
| `propiedades en venta.jpg` | Página venta | 1920x600px |
| `propiedades en arriendo.jpg` | Página arriendo | 1920x600px |
| `Contacto.jpg` | Página contacto | 1920x600px |

**🔧 Pasos para cambiar:**
1. Preparar nueva imagen con el tamaño recomendado
2. Renombrar con el MISMO nombre del archivo existente
3. Reemplazar en la carpeta `public/images/`
4. ✅ El cambio es inmediato

### **2. Logo del Sitio**

**📍 Archivo:** `public/images/logo.png`
- **Tamaño:** 200x80px (transparente)
- **Formato:** PNG recomendado
- **Ubicación:** Se muestra en header y footer

---

## 📝 **CÓMO MODIFICAR TEXTOS**

### **1. Página de Inicio**

**📍 Archivo:** `resources/views/public/properties/index.blade.php`

**Secciones editables:**

```html
<!-- SLIDER PRINCIPAL -->
Línea ~45: <h1>Tu Nuevo Hogar te Está Esperando</h1>
Línea ~46: <p>Explora propiedades únicas en el corazón del Eje Cafetero...</p>

<!-- SEGUNDO SLIDE -->
Línea ~55: <h1>Publique su Propiedad Gratis</h1>
Línea ~56: <p>Consigne su propiedad con nosotros...</p>

<!-- SECCIÓN BÚSQUEDA -->
Línea ~75: <h3>Encuentra tu Propiedad Ideal</h3>
Línea ~76: <p>Filtra por ubicación, precio y características</p>

<!-- PROPIEDADES DESTACADAS -->
Línea ~150: <h2>Propiedades Destacadas</h2>
Línea ~151: <p>Las mejores oportunidades del momento</p>

<!-- PROPIEDADES EN VENTA -->
Línea ~220: <h2>Propiedades en Venta</h2>
Línea ~221: <p>Encuentra tu hogar ideal</p>

<!-- PROPIEDADES EN ARRIENDO -->
Línea ~290: <h2>Propiedades en Arriendo</h2>
Línea ~291: <p>Tu próximo hogar te espera</p>
```

### **2. Página de Contacto**

**📍 Archivo:** `resources/views/public/contact.blade.php`

```html
<!-- BANNER PRINCIPAL -->
Línea ~8: <h1>Contáctanos</h1>
Línea ~9: <p>Estamos aquí para ayudarte a encontrar la propiedad perfecta...</p>

<!-- INFORMACIÓN DE CONTACTO -->
Línea ~45: <h4>Información de contacto</h4>
Línea ~50: Dirección: Armenia, Quindío, Colombia
Línea ~58: Teléfono: +57 3164088777
Línea ~66: Email: gerencia@ventadirectaquindio.com
Línea ~74: Horarios: Lun - Vie: 8:00 AM - 5:00 PM
```

### **3. Footer (Todas las páginas)**

**📍 Archivo:** `resources/views/layouts/public.blade.php`

```html
<!-- INFORMACIÓN EMPRESA -->
Línea ~180: <h5>Venta Directa Quindío</h5>
Línea ~181: <p>Tu socio de confianza en bienes raíces...</p>

<!-- DATOS DE CONTACTO -->
Línea ~190: <p>Armenia, Quindío, Colombia</p>
Línea ~191: <p>+57 3164088777</p>
Línea ~192: <p>gerencia@ventadirectaquindio.com</p>
```

---

## 🏙️ **PÁGINAS DE CIUDADES**

### **Modificar información de ciudades**

**📍 Archivo:** `app/Http/Controllers/CityController.php`

**Líneas 10-30:** Array con información de ciudades

```php
'armenia' => [
    'name' => 'Armenia',
    'description' => 'Capital del Quindío, centro económico...',
    'population' => '300,000',
    'neighborhoods' => ['Centro', 'Modelo', 'La Castellana'...]
]
```

**Para agregar nueva ciudad:**
1. Agregar entrada en el array `$cities`
2. Agregar ruta en `routes/web.php`
3. Actualizar `sitemap.xml`

---

## 📧 **INFORMACIÓN DE CONTACTO**

### **Cambiar datos de contacto en todo el sitio**

**📍 Archivos a modificar:**

1. **`.env`** - Email principal:
   ```
   MAIL_FROM_ADDRESS="gerencia@ventadirectaquindio.com"
   ```

2. **Layout principal** (`resources/views/layouts/public.blade.php`):
   - Línea ~190: Teléfono
   - Línea ~192: Email

3. **Página de contacto** (`resources/views/public/contact.blade.php`):
   - Líneas 58, 66, 74: Datos de contacto

---

## 🎨 **COLORES Y ESTILOS**

### **Cambiar colores principales**

**📍 Archivo:** `resources/views/layouts/public.blade.php`

**Clases CSS principales:**
- `bg-success` = Verde principal
- `bg-primary` = Azul principal  
- `bg-warning` = Amarillo/Naranja
- `text-success` = Texto verde

**Para cambios mayores de diseño:**
- Modificar Bootstrap en `public/css/`
- Usar clases CSS personalizadas

---

## 🔧 **HERRAMIENTAS NECESARIAS**

### **Para editar archivos:**
- **Notepad++** (Windows)
- **Visual Studio Code** (Recomendado)
- **Sublime Text**

### **Para imágenes:**
- **Photoshop** / **GIMP** (gratuito)
- **Canva** (online)
- **Paint.NET** (gratuito)

---

## ⚠️ **PRECAUCIONES IMPORTANTES**

### **ANTES de modificar:**
1. ✅ **Hacer backup** del archivo original
2. ✅ **Probar en local** antes de subir a producción
3. ✅ **Mantener nombres** de archivos exactos
4. ✅ **Respetar tamaños** de imágenes recomendados

### **NO modificar:**
- ❌ Archivos en `vendor/`
- ❌ Archivos en `storage/`
- ❌ Archivos `.php` del core de Laravel
- ❌ Base de datos directamente

---

## 📞 **SOPORTE TÉCNICO**

**Para cambios complejos contactar:**
- **Desarrollador:** Faiver Clavijo
- **Email:** gerencia@ventadirectaquindio.com
- **Teléfono:** +57 3164088777

---

## 🚀 **CAMBIOS FRECUENTES - GUÍA RÁPIDA**

### **Cambiar banner principal:**
1. Ir a `public/images/`
2. Reemplazar `banner 1.jpg`
3. ✅ Listo

### **Cambiar teléfono:**
1. Buscar `+57 3164088777` en archivos
2. Reemplazar por nuevo número
3. ✅ Listo

### **Cambiar email:**
1. Buscar `gerencia@ventadirectaquindio.com`
2. Reemplazar por nuevo email
3. ✅ Listo

### **Agregar nueva propiedad:**
1. Ir a `/admin/properties`
2. Clic en "Crear Propiedad"
3. Llenar formulario
4. ✅ Listo

---

*📅 Última actualización: Enero 2025*
*👨‍💻 Desarrollado por: Faiver Clavijo*
