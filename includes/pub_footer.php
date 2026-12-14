<?php
// Pie público con el estilo de HazMiViaje / Anfitrión (solo con PORTADA_VISUAL).
$pubWhatsapp = $pubWhatsapp ?? whatsapp_sitio($pdo);
?>
<?php if (empty($pubSoloCabecera)): ?>
</main>
<?php endif; ?>
<?php if ($pubWhatsapp && empty($pubSinFlotante)): ?>
<a class="pub-wa-flotante" href="<?= e(whatsapp_link($pubWhatsapp, 'Hola, quiero información para reservar en ' . brand_name())) ?>" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp al <?= e(whatsapp_visible($pubWhatsapp)) ?>"><?= pub_icono('whatsapp') ?></a>
<?php endif; ?>
<footer class="pub-footer">
  <div class="pub-wrap pub-footer-in">
    <div>
      <span class="pub-logo-txt">
        <span class="pub-logo-name"><?= e(brand_name()) ?></span>
        <span class="pub-logo-tag"><?= e(brand_tagline()) ?></span>
      </span>
      <p class="pub-footer-texto"><?= e(portada_texto()) ?></p>
    </div>
    <nav aria-label="Alojamientos">
      <h2>Alojamientos</h2>
      <a href="alojamientos.php">Todos</a>
      <?php foreach (tipos_alojamiento() as $clave => $info): if (isset($pubTipos) && !in_array($clave, $pubTipos, true)) continue; ?>
        <a href="alojamientos.php?tipo=<?= e($clave) ?>"><?= e($info['plural']) ?></a>
      <?php endforeach; ?>
    </nav>
    <nav aria-label="Contacto">
      <h2>Contacto</h2>
      <?php if ($pubWhatsapp): ?>
        <a href="<?= e(whatsapp_link($pubWhatsapp, 'Hola, quiero información para reservar en ' . brand_name())) ?>" target="_blank" rel="noopener" class="pub-footer-wa"><?= pub_icono('whatsapp') ?>WhatsApp <?= e(whatsapp_visible($pubWhatsapp)) ?></a>
      <?php endif; ?>
      <a href="login.php">Administración</a>
    </nav>
  </div>
  <p class="pub-footer-legal">&copy; <?= date('Y') ?> <?= e(brand_name()) ?> · <?= e(brand_tagline()) ?></p>
</footer>
<?php if (empty($pubSoloCabecera)): ?>
</body>
</html>
<?php endif; ?>
