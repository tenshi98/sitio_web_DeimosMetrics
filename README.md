# Sitio Web DeimosMetrics

## Tabla de Contenidos
- [Tecnologías utilizadas](#tecnologías-utilizadas)
- [Características](#características)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Configuración](#configuración)
- [Cómo ejecutar el proyecto](#cómo‑ejecutar‑el‑proyecto)
- [Estructura de carpetas](#estructura-de-carpetas)
- [Explicaciones de módulos](#explicaciones-de-módulos)
- [Notas Adicionales](#notas-adicionales)

---

## Tecnologías utilizadas
- **PHP** (versión 7.4 o superior)
- **HTML5 & CSS3** para la presentación de vistas
- **Servidor web** (Apache o Nginx)
- **SMTP** para envío de correos electrónicos
- **Fat Free Framework** (versión 3.9) Un microframework PHP potente y fácil de usar, diseñado para ayudarte a crear aplicaciones web dinámicas y robustas.

---

## Características
- Arquitectura modular con `controllers` y `views` separados.
- Configuración centralizada de la aplicación y del correo.
- Rutas limpias gestionadas desde `public/index.php`.
- Vistas estáticas pre‑maquetadas para cada sección del sitio.

---

## Requisitos
- Servidor web con soporte PHP.
- Acceso a un servidor SMTP para los correos.
- Permisos de lectura/escritura en la carpeta `public`.

---

## Instalación
1. Mover las carpetas sites_deimosMetrics_web y vendors al directorio que servirá tu sitio web.
2. Configurar un dominio o subdominio que apunte a la carpeta `public` (p.ej., `example.com` → `.../sites_deimosMetrics_web/public`).
3. Ajustar los permisos de la carpeta `public` para que el servidor web pueda servir los archivos.

---

## Configuración
La configuración del proyecto se encuentra en **`sites_deimosMetrics_web/app/config`**:

- **`ConfigAPP.php`**: contiene datos básicos de la página (título del sitio, descripción del sitio, etc.).
- **`ConfigMail.php`**: incluye la configuración del servidor SMTP (host, puerto, usuario, contraseña) y los correos propios del servidor.

Edita estos archivos con los valores correspondientes a tu entorno antes de poner el sitio en producción.

---

## Cómo ejecutar el proyecto
Una vez configurado el dominio/subdominio, simplemente abre tu navegador y visita la URL correspondiente, por ejemplo:
```
https://www.tu-dominio.com/
```
El archivo `public/index.php` se encargará de enrutar las peticiones a los controladores y vistas adecuados.

---

## Estructura de carpetas
```
sitio_web_DeimosMetrics/
├─ sites_deimosMetrics_web/
│  ├─ app/
│  │  ├─ config/
│  │  │  ├─ ConfigAPP.php        # Configuración básica del sitio
│  │  │  └─ ConfigMail.php      # Configuración SMTP
│  │  ├─ modules/
│  │  │  └─ index/
│  │  │     ├─ controller/
│  │  │     │   └─ main.php       # Controlador principal
│  │  │     └─ views/       # carpeta con las vistas
│  │  └─ templates/        # Plantillas reutilizables (header, footer, etc.)
│  └─ public/
│     └─ index.php                 # Punto de entrada y rutas de navegación
└─ Vendors/   # carpeta con las librerias necesarias para el funcionamiento
```

---

## Explicaciones de módulos
- **`ConfigAPP.php`**: Define constantes o variables que describen la aplicación (nombre, versión, URL base). Estas se usan en las vistas para generar meta‑información.
- **`ConfigMail.php`**: Configura los parámetros del servidor SMTP (host, puerto, TLS/SSL, credenciales) y los correos de remitente y destinatario.
- **`main.php` (controller)**: Recoge la lógica de cada página y pasa los datos necesarios a las vistas. Actúa como puente entre la capa de datos y la capa de presentación.
- **Vistas (`main-*.php`)**: Plantillas HTML que renderizan el contenido de cada sección del sitio. Cada archivo corresponde a una ruta amigable manejada por `index.php`.
- **`index.php` (public)**: Archivo de arranque que define las rutas (por ejemplo, `/acerca`, `/contacto`, `/servicios`) y llama al controlador correspondiente.

---

## Notas Adicionales
- Mantén siempre una copia de seguridad de los archivos de configuración antes de modificarlos.
- Si utilizas un certificado SSL, configura tu servidor web para servir el sitio mediante HTTPS.
- Revisa los logs del servidor (Apache/Nginx y PHP) para depurar cualquier error de ruta o envío de correo.
- Puedes ampliar el proyecto añadiendo más módulos bajo `app/modules/` siguiendo la misma estructura de `controller` y `views`.
