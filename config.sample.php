<?php
// Copia este archivo como config.php y completa tus datos reales.
// config.php NO se sube a git (ver .gitignore) para no exponer credenciales.

// Datos de la base de datos MySQL (los obtienes en hPanel > Bases de datos > MySQL)
define('DB_HOST', 'localhost');
define('DB_NAME', 'u000000000_inmuebles');
define('DB_USER', 'u000000000_usuario');
define('DB_PASS', 'CAMBIA_ESTA_CONTRASENA');

// URL pública de esta aplicación
define('APP_URL', 'https://inmueblespordias.nagoscale.com');

// --- Marca (opcional) ---
// Estas 4 líneas son las únicas que hay que cambiar para instalar esta misma
// plataforma con la identidad de otro cliente (white-label). Si las quitas o
// las comentas, la app usa los valores de NagoScale por defecto.
// define('BRAND_NAME', 'Mi Marca');
// define('BRAND_TAGLINE', 'Inmuebles por Días');
// define('BRAND_PRIMARY_COLOR', '#0E57E1');
// define('BRAND_DARK_COLOR', '#131E41');
// Además, sube el logo del cliente reemplazando assets/img/header-banner.png
// y assets/img/favicon.png.

// --- Panel administrativo (opcional) ---
// Por defecto el panel muestra el desglose 75% propietario / 25% comisión
// en reservas, reportes y exportes. Si este cliente no debe verlo (solo el
// valor total de cada reserva), descomenta esta línea:
// define('SHOW_COMISION_SPLIT', false);

// --- Precios (opcional) ---
// Noches que se cobran con el precio de fin de semana (1 = lunes ... 7 = domingo).
// Por defecto viernes y sábado. Para viernes, sábado y domingo:
// define('NOCHES_FIN_DE_SEMANA', [5, 6, 7]);

// --- Administración (opcional) ---
// Por defecto cualquiera puede crear una cuenta en register.php y publicar sus
// propios alojamientos. Si UNA sola persona administra todos los inmuebles,
// pon false: register.php solo permitirá crear la primera cuenta.
// define('REGISTRO_ABIERTO', false);

// --- Portada pública (opcional) ---
// Título y texto de alojamientos.php. La foto de fondo se toma de
// assets/img/portada.webp (o .jpg / .png) si existe.
// define('PORTADA_TITULO', 'Cabañas frente al mar');
// define('PORTADA_TEXTO', 'Reserva directo, sin intermediarios.');
// Título de la sección del video (assets/img/portada-video.mp4).
// define('PORTADA_VIDEO_TITULO', 'Así se vive el destino');

// --- Portada visual (opcional) ---
// Con true, la raíz abre inicio.php (portada con buscador, tipos, destacados,
// video y destinos) y el listado y la ficha usan la cabecera pública.
// Imágenes opcionales en assets/img/: cat-cabana, cat-apartamento,
// cat-alojamiento y dest-<nombre> (.webp, .jpg o .png).
// define('PORTADA_VISUAL', true);
// define('PORTADA_ETIQUETA', 'Destino · Región');
// define('DESTINOS_CERCANOS', [
//     ['nombre' => 'Playa principal', 'texto' => 'Descripción corta.', 'img' => 'dest-playa'],
// ]);
// Color de acento (sol del logo, detalles); por defecto dorado #F5B83D.
// define('BRAND_ACCENT_COLOR', '#F2B705');
