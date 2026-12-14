<?php
// ZD Turismo · Cabañas frente al mar (Coveñas).
// Escrito por instalar.php. No lo subas a git.

define('DB_HOST', 'localhost');
define('DB_NAME', '__DB_NAME__');
define('DB_USER', '__DB_USER__');
define('DB_PASS', '__DB_PASS__');

define('APP_URL', 'https://zdturismo.nagoscale.com');

// Marca y colores del mar Caribe
define('BRAND_NAME', 'ZD Turismo');
define('BRAND_TAGLINE', 'Cabañas frente al mar en Coveñas');
define('BRAND_PRIMARY_COLOR', '#087F8C'); // turquesa (contraste AA con texto blanco)
define('BRAND_DARK_COLOR', '#0B3142');    // azul profundo

// Fin de semana = noches de viernes, sábado y domingo
define('NOCHES_FIN_DE_SEMANA', [5, 6, 7]);

// Una sola persona administra todos los inmuebles
define('REGISTRO_ABIERTO', false);

// Portada
define('PORTADA_TITULO', 'Cabañas frente al mar en Coveñas');
define('PORTADA_TEXTO', 'Despierta con el sonido del mar Caribe. Cabañas, apartamentos y alojamientos en Coveñas, reservando directo con nosotros.');
define('PORTADA_VIDEO_TITULO', 'Así se vive Coveñas');

// Sin reparto 75/25 en el panel: todo es del mismo administrador
define('SHOW_COMISION_SPLIT', false);
