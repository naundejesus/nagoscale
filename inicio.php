<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

// Portada visual (estilo HazMiViaje / Anfitrión). Sin PORTADA_VISUAL se usa alojamientos.php.
if (!portada_visual()) {
    header('Location: alojamientos.php');
    exit;
}

$fotoPortadaSql = '(SELECT archivo FROM apartamento_fotos f WHERE f.apartamento_id = a.id ORDER BY f.es_principal DESC, f.id ASC LIMIT 1)';

// Tipos publicados, con cuántos hay y el precio más bajo de cada uno.
$tipos = $pdo->query(
    "SELECT tipo, COUNT(*) AS total, MIN(precio_noche) AS desde
     FROM apartamentos WHERE tipo IS NOT NULL GROUP BY tipo"
)->fetchAll(PDO::FETCH_UNIQUE);

$destacados = $pdo->query(
    "SELECT a.id, a.nombre, a.tipo, a.zona, a.ciudad, a.capacidad_huespedes, a.habitaciones, a.precio_noche,
            $fotoPortadaSql AS foto,
            (SELECT COALESCE(AVG(calificacion), 0) FROM resenas r WHERE r.apartamento_id = a.id) AS promedio,
            (SELECT COUNT(*) FROM resenas r WHERE r.apartamento_id = a.id) AS total_resenas
     FROM apartamentos a
     ORDER BY (foto IS NULL), a.precio_noche IS NULL, a.id DESC
     LIMIT 6"
)->fetchAll();

$textosTipo = [
    'cabana' => 'Frente al mar, con espacio para la familia o el grupo.',
    'apartamento' => 'Cómodos y equipados, a pasos de la playa.',
    'alojamiento' => 'Habitaciones y opciones para todos los planes.',
];
$iconosTipo = ['cabana' => 'casa', 'apartamento' => 'edificio', 'alojamiento' => 'cama'];

$destinos = defined('DESTINOS_CERCANOS') && is_array(DESTINOS_CERCANOS) ? DESTINOS_CERCANOS : [];
$whatsapp = whatsapp_sitio($pdo);
$fotoHero = portada_imagen();
$video = portada_video();
$galeria = portada_galeria();
$hoy = date('Y-m-d');

$tituloPagina = null;
$pubActual = 'inicio';
require __DIR__ . '/includes/pub_header.php';
?>
<section class="pub-hero">
  <?php if ($fotoHero): ?>
    <img class="pub-hero-foto" src="<?= e($fotoHero) ?>" alt="" fetchpriority="high">
    <div class="pub-hero-velo"></div>
  <?php endif; ?>
  <div class="pub-wrap pub-hero-in">
    <p class="pub-eyebrow"><?= e(defined('PORTADA_ETIQUETA') ? PORTADA_ETIQUETA : brand_tagline()) ?></p>
    <h1><?= e(portada_titulo()) ?></h1>
    <p class="pub-hero-sub"><?= e(portada_texto()) ?></p>
  </div>
</section>

<div class="pub-wrap pub-buscador-wrap">
  <form class="pub-buscador" action="alojamientos.php" method="get" role="search">
    <?php if (count($tipos) > 1): ?>
      <fieldset class="pub-tabs">
        <legend class="pub-oculto">¿Qué tipo de estadía buscas?</legend>
        <label class="pub-tab"><input type="radio" name="tipo" value="" checked><span><?= pub_icono('palmera') ?>Todos</span></label>
        <?php foreach (tipos_alojamiento() as $clave => $info): if (!isset($tipos[$clave])) continue; ?>
          <label class="pub-tab"><input type="radio" name="tipo" value="<?= e($clave) ?>"><span><?= pub_icono($iconosTipo[$clave]) ?><?= e($info['plural']) ?></span></label>
        <?php endforeach; ?>
      </fieldset>
    <?php endif; ?>
    <div class="pub-buscador-fila">
      <label class="pub-campo">
        <span class="pub-campo-etq">Llegada</span>
        <span class="pub-campo-in"><?= pub_icono('calendario') ?><input type="date" name="checkin" min="<?= e($hoy) ?>"></span>
      </label>
      <label class="pub-campo">
        <span class="pub-campo-etq">Salida</span>
        <span class="pub-campo-in"><?= pub_icono('calendario') ?><input type="date" name="checkout" min="<?= e($hoy) ?>"></span>
      </label>
      <label class="pub-campo pub-campo-corto">
        <span class="pub-campo-etq">Huéspedes</span>
        <span class="pub-campo-in"><?= pub_icono('usuarios') ?><input type="number" name="huespedes" min="1" max="50" placeholder="¿Cuántos?"></span>
      </label>
      <button type="submit" class="pub-btn pub-btn-primario pub-btn-grande"><?= pub_icono('buscar') ?>Buscar</button>
    </div>
  </form>

  <ul class="pub-sellos">
    <li class="pub-sello"><span class="pub-sello-ico"><?= pub_icono('ola') ?></span><span class="pub-sello-txt"><strong>Frente al mar</strong><span>Despierta con la brisa del Caribe</span></span></li>
    <li class="pub-sello"><span class="pub-sello-ico"><?= pub_icono('escudo') ?></span><span class="pub-sello-txt"><strong>Reserva directa</strong><span>Sin intermediarios ni cargos ocultos</span></span></li>
    <li class="pub-sello"><span class="pub-sello-ico"><?= pub_icono('etiqueta') ?></span><span class="pub-sello-txt"><strong>Precios claros</strong><span>Ves el total antes de reservar</span></span></li>
    <li class="pub-sello"><span class="pub-sello-ico"><?= pub_icono('whatsapp') ?></span><span class="pub-sello-txt"><strong>Atención por WhatsApp</strong><span>Te respondemos personalmente</span></span></li>
  </ul>
</div>

<?php if ($tipos): ?>
<section class="pub-wrap pub-seccion">
  <div class="pub-seccion-cab">
    <div>
      <h2>Elige tu estadía</h2>
      <p>Cabañas, apartamentos y alojamientos para cada plan</p>
    </div>
  </div>
  <div class="pub-categorias">
    <?php foreach (tipos_alojamiento() as $clave => $info): if (!isset($tipos[$clave])) continue; ?>
      <?php $foto = imagen_sitio('cat-' . $clave); ?>
      <a href="alojamientos.php?tipo=<?= e($clave) ?>" class="pub-categoria">
        <span class="pub-media pub-media-tipo">
          <?php if ($foto): ?><img src="<?= e($foto) ?>" alt="" loading="lazy"><?php else: ?><?= pub_icono($iconosTipo[$clave], 'pub-ico-xl') ?><?php endif; ?>
        </span>
        <div class="pub-categoria-cuerpo">
          <span class="pub-categoria-badge"><?= pub_icono($iconosTipo[$clave]) ?></span>
          <div class="pub-categoria-txt">
            <h3><?= e($info['plural']) ?> <small class="pub-cuenta"><?= (int) $tipos[$clave]['total'] ?></small></h3>
            <p><?= e($textosTipo[$clave]) ?><?php if ($tipos[$clave]['desde'] !== null): ?> Desde <strong><?= e(formatCOP($tipos[$clave]['desde'])) ?></strong> la noche.<?php endif; ?></p>
          </div>
          <span class="pub-flecha"><?= pub_icono('flecha') ?></span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($destacados): ?>
<section class="pub-wrap pub-seccion">
  <div class="pub-seccion-cab">
    <div>
      <h2>Nuestros alojamientos</h2>
      <p>Reserva directo con nosotros</p>
    </div>
    <a class="pub-ver-todos" href="alojamientos.php">Ver todos <?= pub_icono('flecha') ?></a>
  </div>
  <div class="pub-grid pub-grid-3">
    <?php foreach ($destacados as $a): ?>
      <a href="reservar_form.php?apartamento_id=<?= (int) $a['id'] ?>" class="pub-tarjeta">
        <span class="pub-media pub-media-tipo">
          <?php if ($a['foto']): ?><img src="assets/uploads/apartamentos/<?= e($a['foto']) ?>" alt="" loading="lazy"><?php else: ?><?= pub_icono('casa', 'pub-ico-xl') ?><?php endif; ?>
          <?php if (tipo_alojamiento_label($a['tipo'])): ?><span class="pub-tarjeta-tipo"><?= e(tipo_alojamiento_label($a['tipo'])) ?></span><?php endif; ?>
        </span>
        <div class="pub-tarjeta-cuerpo">
          <h3><?= e($a['nombre']) ?></h3>
          <span class="pub-tarjeta-meta">
            <?php $lugar = trim(implode(', ', array_filter([$a['zona'], $a['ciudad']]))); ?>
            <?php if ($lugar !== ''): ?><span><?= pub_icono('pin') ?><?= e($lugar) ?></span><?php endif; ?>
            <?php if ($a['capacidad_huespedes'] !== null): ?><span><?= pub_icono('usuarios') ?>Hasta <?= (int) $a['capacidad_huespedes'] ?></span><?php endif; ?>
            <?php if ($a['habitaciones'] !== null): ?><span><?= pub_icono('cama') ?><?= (int) $a['habitaciones'] ?> hab.</span><?php endif; ?>
          </span>
          <?php if ((int) $a['total_resenas'] > 0): ?>
            <span class="pub-tarjeta-nota"><span class="pub-estrella">★</span> <?= e(number_format((float) $a['promedio'], 1)) ?> · <?= (int) $a['total_resenas'] ?> reseña<?= (int) $a['total_resenas'] === 1 ? '' : 's' ?></span>
          <?php endif; ?>
          <span class="pub-tarjeta-pie">
            <?php if ($a['precio_noche'] !== null): ?>
              <span class="pub-precio"><small>Desde</small><strong><?= e(formatCOP($a['precio_noche'])) ?></strong><small>por noche</small></span>
            <?php else: ?>
              <span class="pub-precio"><small>Precio</small><strong>A consultar</strong></span>
            <?php endif; ?>
            <span class="pub-btn pub-btn-primario pub-btn-chico">Ver y reservar</span>
          </span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($video || $galeria): ?>
<?php $posterVideo = imagen_sitio('portada-video') ?? $fotoHero; ?>
<section class="pub-wrap pub-seccion">
  <div class="pub-vive<?= $video ? '' : ' pub-vive-sin-video' ?>">
    <div class="pub-vive-txt">
      <p class="pub-vive-etq"><?= pub_icono('sol') ?><?= e(defined('PORTADA_ETIQUETA') ? PORTADA_ETIQUETA : brand_tagline()) ?></p>
      <h2><?= e(portada_video_titulo()) ?></h2>
      <p>Playa de arena clara, kioscos de palma, agua tranquila y la mejor comida de mar. Así te espera <?= e(brand_name()) ?>.</p>
      <ul class="pub-vive-puntos">
        <li><?= pub_icono('ola') ?>Mar tranquilo, ideal para niños</li>
        <li><?= pub_icono('palmera') ?>Kioscos de palma frente a la playa</li>
        <li><?= pub_icono('sol') ?>Atardeceres sobre el Golfo de Morrosquillo</li>
      </ul>
      <?php if ($galeria): ?>
        <div class="pub-vive-galeria">
          <?php foreach ($galeria as $foto): ?><img src="<?= e($foto) ?>" alt="" loading="lazy"><?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <?php if ($video): ?>
      <div class="pub-vive-marco">
        <video class="pub-vive-video" controls muted loop playsinline preload="none" data-auto<?= $posterVideo ? ' poster="' . e($posterVideo) . '"' : '' ?>>
          <source src="<?= e($video) ?>" type="video/mp4">
        </video>
      </div>
    <?php endif; ?>
  </div>
</section>
<script>
(function () {
  var v = document.querySelector('video[data-auto]');
  if (!v || !('IntersectionObserver' in window)) return;
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var porScript = false, pausadoPorUsuario = false;
  v.addEventListener('pause', function () { if (!porScript && !v.ended) pausadoPorUsuario = true; porScript = false; });
  v.addEventListener('play', function () { pausadoPorUsuario = false; });
  new IntersectionObserver(function (es) {
    es.forEach(function (e) {
      if (e.isIntersecting) {
        if (v.paused && !pausadoPorUsuario) { var p = v.play(); if (p && p.catch) p.catch(function () {}); }
      } else if (!v.paused) { porScript = true; v.pause(); }
    });
  }, { threshold: 0.4 }).observe(v);
})();
</script>
<?php endif; ?>

<?php if ($destinos): ?>
<section class="pub-wrap pub-seccion">
  <div class="pub-seccion-cab">
    <div>
      <h2>Qué hacer cerca</h2>
      <p>Planes para completar tu viaje</p>
    </div>
  </div>
  <div class="pub-destinos">
    <?php foreach ($destinos as $d): ?>
      <?php $foto = imagen_sitio((string) ($d['img'] ?? '')); ?>
      <div class="pub-destino">
        <span class="pub-media pub-media-destino">
          <?php if ($foto): ?><img src="<?= e($foto) ?>" alt="" loading="lazy"><?php else: ?><?= pub_icono('pin', 'pub-ico-xl') ?><?php endif; ?>
        </span>
        <div class="pub-destino-txt">
          <h3><?= e((string) ($d['nombre'] ?? '')) ?></h3>
          <p><?= e((string) ($d['texto'] ?? '')) ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<div class="pub-wrap">
  <section class="pub-banda">
    <div>
      <h2>¿Viajas en grupo o tienes fechas especiales?</h2>
      <p>Escríbenos y armamos tu estadía: temporadas, grupos grandes y planes a la medida.</p>
    </div>
    <?php if ($whatsapp): ?>
      <a class="pub-btn pub-btn-grande" href="<?= e(whatsapp_link($whatsapp, 'Hola, quiero cotizar una estadía en ' . brand_name())) ?>" target="_blank" rel="noopener"><?= pub_icono('whatsapp') ?>Escríbenos por WhatsApp</a>
    <?php else: ?>
      <a class="pub-btn pub-btn-grande" href="alojamientos.php">Ver disponibilidad</a>
    <?php endif; ?>
  </section>
</div>

<?php require __DIR__ . '/includes/pub_footer.php'; ?>
