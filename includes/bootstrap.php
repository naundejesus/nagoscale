<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    $esHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'secure' => $esHttps,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (!is_file(__DIR__ . '/../config.php')) {
    // Instalación nueva: si se subió el instalador, ir a él.
    if (is_file(__DIR__ . '/../instalar.php')) {
        header('Location: instalar.php');
        exit;
    }
    http_response_code(500);
    exit('Falta config.php.');
}
require_once __DIR__ . '/../config.php';
// Opciones de portada sin secretos (opcional), para no tocar config.php.
if (is_file(__DIR__ . '/../config.portada.php')) {
    require_once __DIR__ . '/../config.portada.php';
}
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/reservas_filtro.php';
require_once __DIR__ . '/mailer.php';
