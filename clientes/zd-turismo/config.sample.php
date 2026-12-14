<?php
// ZD Turismo · Cabañas frente al mar (Coveñas).
// Copia este archivo como config.php en la raíz del sitio y completa la base de datos.
// La contraseña real solo va en el servidor; este archivo nunca la lleva.

define('DB_HOST', 'localhost');
define('DB_NAME', 'COMPLETAR_nombre_de_la_base');
define('DB_USER', 'COMPLETAR_usuario_de_la_base');
define('DB_PASS', 'COMPLETAR_EN_EL_SERVIDOR');

define('APP_URL', 'https://COMPLETAR-subdominio.nagoscale.com');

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
