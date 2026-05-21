# Masajes Pro - Sistema de Citas de Masajes Profesionales

Una página web profesional para un spa de masajes con funcionalidades de registro de citas, información de servicios, galería de fotos, mapa de ubicación y formulario de contacto.

## 📋 Características

- ✅ **Registro de Citas**: Modal de registro con validación de teléfono y correo
- ✅ **Formulario de Contacto**: Formulario completo para consultas
- ✅ **Mapa Interactivo**: Ubicación del local con Leaflet
- ✅ **Galería de Fotos**: Galería responsiva de imágenes
- ✅ **Servicios**: Catálogo de 4 servicios diferentes
- ✅ **Información de Contacto**: Teléfono, correo, horarios
- ✅ **Responsive Design**: Compatible con dispositivos móviles

## 🛠️ Tecnologías Utilizadas

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP
- **Componentes**: Leaflet (Mapas), Font Awesome (Iconos)
- **Base de Datos**: JSON (para desarrollo), se puede extender a MySQL/PostgreSQL
- **Soporte Java**: Clases Java para integración backend avanzada

## 📁 Estructura del Proyecto

```
masaje_spa/
├── index.html              # Página principal
├── css/
│   └── styles.css         # Estilos principales
├── js/
│   ├── script.js          # JavaScript principal
│   └── mapa.js            # Configuración del mapa
├── php/
│   ├── config.php         # Configuración
│   ├── registro.php       # Procesar registro de citas
│   └── contacto.php       # Procesar formulario de contacto
├── java/
│   └── RelaxSpaDatabase.java  # Clases Java para BD
├── assets/
│   └── images/            # Carpeta para imágenes
└── datos/                 # Almacenamiento de registros JSON
```

## 🚀 Instalación y Uso

### Requisitos
- Servidor web local (XAMPP, WAMP, MAMP o similar)
- PHP 7.0 o superior
- Navegador web moderno
- (Opcional) Java JDK 8+ si se desea usar el backend Java

### Pasos de Instalación

1. **Copiar archivos al servidor web**:
   ```bash
   cp -r masaje_spa/ C:\xampp\htdocs\
   # o la ubicación de tu servidor web local
   ```

2. **Crear carpeta de datos**:
   ```bash
   mkdir -p masaje_spa/datos
   chmod 755 masaje_spa/datos
   ```

3. **Acceder a la página**:
   ```
   http://localhost/masaje_spa/index.html
   ```

## 📝 Información de Contacto Configurada

- **Nombre del Local**: Masajes Pro
- **Ubicación**: Colonia Miramar, Número 15, Manzanillo, Colima
- **Teléfono**: +52 314 576 2908
- **Horarios**:
  - Lunes - Viernes: 9:00 AM - 8:00 PM
  - Sábado: 10:00 AM - 9:00 PM
  - Domingo: 10:00 AM - 6:00 PM

## 💼 Servicios Disponibles

| Servicio | Precio | Descripción |
|----------|--------|-------------|
| Masaje Relajante | $50 | Masaje corporal completo para aliviar estrés |
| Masaje Deportivo | $60 | Para atletas y personas activas |
| Masaje Terapéutico | $70 | Terapia para dolores crónicos |
| Masaje en Pareja | $120 | Experiencia de dos masajes simultáneamente |

## 🎨 Agregar Imágenes a la Galería

1. Coloca tus imágenes en la carpeta `assets/images/`
2. Asigna los siguientes nombres:
   - `relax1.jpg`
   - `relax2.jpg`
   - `relax3.jpg`
   - `relax4.jpg`
   - `relax5.jpg`
   - `relax6.jpg`

3. Se recomienda que sean de al menos 600x400 píxeles

## 📧 Configurar Envío de Correos

Para habilitar el envío de correos de confirmación:

1. Abre `php/registro.php` y `php/contacto.php`
2. Descomenta las líneas con `mail()`
3. Configura los correos destinatarios según sea necesario

Ejemplo:
```php
mail($correo, $asunto, $mensaje, $headers);
```

## 🗺️ Personalizar el Mapa

Para cambiar la ubicación del mapa, edita `js/mapa.js`:

```javascript
const latitud = 19.0567;      // Cambiar latitud
const longitud = -104.3226;   // Cambiar longitud
```

Obtén las coordenadas desde: https://www.google.com/maps

## 💾 Datos Guardados

Los registros se guardan automáticamente en:
- `datos/registros.json` - Registros de citas
- `datos/contactos.json` - Mensajes de contacto

## 🔐 Validaciones Implementadas

- ✅ Teléfono: Acepta formatos variados (3145762908, 314-576-2908, +52 314 576 2908)
- ✅ Correo: Validación de formato email
- ✅ Campos requeridos: Todos los campos obligatorios son validados
- ✅ Sanitización: Se aplica htmlspecialchars() a todos los datos

## 🎯 Próximas Mejoras

- [ ] Integración completa con base de datos MySQL
- [ ] Sistema de autenticación de usuarios
- [ ] Panel de administración para gestionar citas
- [ ] Notificaciones por SMS
- [ ] Sistema de pago en línea
- [ ] Integración con Google Calendar
- [ ] Reseñas y calificaciones de clientes

## 📞 Contacto y Soporte

Para cambios o actualizaciones en la página, contacta al personal de Masajes Pro al:
**+52 314 576 2908**

## 📄 Licencia

Desarrollado para Masajes Pro - Manzanillo, Colima. 2024-2026

---

**Nota**: Esta es una página de demostración. Para un entorno de producción, se recomienda:
- Implementar HTTPS
- Usar una base de datos robusta (MySQL, PostgreSQL)
- Configurar CORS correctamente
- Implementar autenticación segura
- Hacer backup regular de datos
