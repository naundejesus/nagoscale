<?php
// Cabecera pública con el estilo de HazMiViaje / Anfitrión (solo con PORTADA_VISUAL).
// Variables opcionales: $tituloPagina, $pubActual ('inicio', 'todos' o un tipo de inmueble).

if (!function_exists('pub_icono')) {
    function pub_icono(string $id, string $clase = ''): string
    {
        return '<svg class="pub-ico' . ($clase !== '' ? ' ' . $clase : '') . '" aria-hidden="true"><use href="#i-' . $id . '"/></svg>';
    }
}

$pubActual = $pubActual ?? '';
$pubActivo = fn (string $seccion): string => $pubActual === $seccion ? ' aria-current="page"' : '';
$pubWhatsapp = whatsapp_sitio($pdo);
$pubTipos = $pdo->query('SELECT DISTINCT tipo FROM apartamentos WHERE tipo IS NOT NULL')->fetchAll(PDO::FETCH_COLUMN);
$pubCss = __DIR__ . '/../assets/css/publico.css';
?>
<?php if (empty($pubSoloCabecera)): ?>
<!doctype html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= isset($tituloPagina) ? e($tituloPagina) . ' · ' : '' ?><?= e(brand_name()) ?></title>
<meta name="description" content="<?= e(portada_texto()) ?>">
<meta name="theme-color" content="<?= e(brand_primary_color()) ?>">
<link rel="icon" type="image/png" href="assets/img/favicon.png">
<link rel="stylesheet" href="assets/css/publico.css?v=<?= e((string) (@filemtime($pubCss) ?: time())) ?>">
<?= estilo_publico() ?>
</head>
<body class="pub">
<?php endif; ?>
<svg class="pub-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
  <symbol id="i-cama" viewBox="0 0 24 24"><path d="M3 18v-6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6M3 15h18M3 18v2M21 18v2M6 10V7.5A1.5 1.5 0 0 1 7.5 6h3A1.5 1.5 0 0 1 12 7.5V10"/></symbol>
  <symbol id="i-casa" viewBox="0 0 24 24"><path d="M4 11 12 4l8 7v9H4zM10 20v-5h4v5"/></symbol>
  <symbol id="i-edificio" viewBox="0 0 24 24"><path d="M5 21V4h10v17M15 9h4v12M3 21h18M8 7h1M11 7h1M8 11h1M11 11h1M8 15h1M11 15h1"/></symbol>
  <symbol id="i-palmera" viewBox="0 0 24 24"><path d="M12 21c0-5 .5-9 1.5-12M13.5 9C12 6 9 5 5 6c3 0 5.5 1.5 6.5 4M13.5 9c1-3 4-4.5 7.5-3.5-3 .5-5 2-5.5 4.5M13.5 9C15 7 18.5 7.5 20 10M13.5 9c-2-1-5.5 0-7 3M6 21h12"/></symbol>
  <symbol id="i-ola" viewBox="0 0 24 24"><path d="M2 12c2-2 4-2 6 0s4 2 6 0 4-2 6 0M2 17c2-2 4-2 6 0s4 2 6 0 4-2 6 0M2 7c2-2 4-2 6 0s4 2 6 0 4-2 6 0"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></symbol>
  <symbol id="i-buscar" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></symbol>
  <symbol id="i-usuario" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="10" r="3"/><path d="M6.5 18.5a6.5 6.5 0 0 1 11 0"/></symbol>
  <symbol id="i-usuarios" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6.5 6.5 0 0 1 3.5 6"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></symbol>
  <symbol id="i-cerrar" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></symbol>
  <symbol id="i-flecha" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
  <symbol id="i-escudo" viewBox="0 0 24 24"><path d="M12 3 5 6v5c0 4.5 3 8.3 7 10 4-1.7 7-5.5 7-10V6z"/><path d="m9 12 2 2 4-4"/></symbol>
  <symbol id="i-etiqueta" viewBox="0 0 24 24"><path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8.5" r="1.5"/></symbol>
  <symbol id="i-whatsapp" viewBox="0 0 24 24"><path fill="currentColor" stroke="none" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></symbol>
  <symbol id="i-chat" viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1.1-4.9A8 8 0 1 1 21 12z"/></symbol>
  <symbol id="i-calendario" viewBox="0 0 24 24"><rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/></symbol>
  <symbol id="i-sol" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></symbol>
</svg>
<a class="pub-saltar" href="#contenido">Saltar al contenido</a>
<header class="pub-header">
  <div class="pub-wrap pub-header-in">
    <a href="index.php" class="pub-logo">
      <svg class="pub-logo-mark" viewBox="0 0 40 40" aria-hidden="true" focusable="false">
        <circle cx="25" cy="14" r="7.5" fill="var(--sol)"/>
        <path d="M4 25.5c4-3.2 8-3.2 12 0s8 3.2 12 0 7-3 8-3" fill="none" stroke="var(--azul)" stroke-width="3.4" stroke-linecap="round"/>
        <path d="M8 33c4-3.2 8-3.2 12 0s8 3.2 12 0" fill="none" stroke="var(--media-2)" stroke-width="3.4" stroke-linecap="round"/>
      </svg>
      <span class="pub-logo-txt">
        <span class="pub-logo-name"><?= e(brand_name()) ?></span>
        <span class="pub-logo-tag"><?= e(brand_tagline()) ?></span>
      </span>
    </a>
    <nav class="pub-nav" aria-label="Principal">
      <a href="alojamientos.php"<?= $pubActivo('todos') ?>>Todos</a>
      <?php foreach (tipos_alojamiento() as $clave => $info): if (!in_array($clave, $pubTipos, true)) continue; ?>
        <a href="alojamientos.php?tipo=<?= e($clave) ?>"<?= $pubActivo($clave) ?>><?= e($info['plural']) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="pub-acciones">
      <?php if (current_user_id()): ?>
        <a href="reservas.php"><?= pub_icono('usuario') ?>Mi panel</a>
      <?php else: ?>
        <a href="login.php"><?= pub_icono('usuario') ?>Iniciar sesión</a>
      <?php endif; ?>
      <?php if ($pubWhatsapp): ?>
        <a href="<?= e(whatsapp_link($pubWhatsapp, 'Hola, quiero información para reservar en ' . brand_name())) ?>" class="pub-btn pub-btn-wa" target="_blank" rel="noopener" aria-label="WhatsApp <?= e(whatsapp_visible($pubWhatsapp)) ?>"><?= pub_icono('whatsapp') ?><?= e(whatsapp_visible($pubWhatsapp)) ?></a>
      <?php else: ?>
        <a href="alojamientos.php" class="pub-btn pub-btn-primario">Reservar</a>
      <?php endif; ?>
    </div>
    <details class="pub-menu-movil">
      <summary aria-label="Menú"><?= pub_icono('menu', 'pub-ico-abrir') ?><?= pub_icono('cerrar', 'pub-ico-cerrar') ?></summary>
      <nav class="pub-menu-panel" aria-label="Menú móvil">
        <a href="alojamientos.php"<?= $pubActivo('todos') ?>><?= pub_icono('palmera') ?>Todos los alojamientos</a>
        <?php foreach (tipos_alojamiento() as $clave => $info): if (!in_array($clave, $pubTipos, true)) continue; ?>
          <a href="alojamientos.php?tipo=<?= e($clave) ?>"<?= $pubActivo($clave) ?>><?= pub_icono($clave === 'apartamento' ? 'edificio' : ($clave === 'cabana' ? 'casa' : 'cama')) ?><?= e($info['plural']) ?></a>
        <?php endforeach; ?>
        <hr class="pub-menu-sep">
        <?php if (current_user_id()): ?>
          <a href="reservas.php"><?= pub_icono('usuario') ?>Mi panel</a>
        <?php else: ?>
          <a href="login.php"><?= pub_icono('usuario') ?>Iniciar sesión</a>
        <?php endif; ?>
        <?php if ($pubWhatsapp): ?>
          <a href="<?= e(whatsapp_link($pubWhatsapp, 'Hola, quiero información para reservar en ' . brand_name())) ?>" class="pub-btn pub-btn-wa" target="_blank" rel="noopener"><?= pub_icono('whatsapp') ?>WhatsApp <?= e(whatsapp_visible($pubWhatsapp)) ?></a>
        <?php endif; ?>
      </nav>
    </details>
  </div>
</header>
<?php if (empty($pubSoloCabecera)): ?>
<main id="contenido" class="pub-main">
<?php endif; ?>
