<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$id = (int) ($_GET['id'] ?? 0);
$token = (string) ($_GET['t'] ?? '');

$solicitud = null;
if ($id > 0 && $token !== '') {
    $stmt = $pdo->prepare(
        'SELECT s.*, a.nombre AS apartamento_nombre, a.direccion, a.user_id
         FROM solicitudes s
         JOIN apartamentos a ON a.id = s.apartamento_id
         WHERE s.id = ?'
    );
    $stmt->execute([$id]);
    $fila = $stmt->fetch();

    // Posesión del token (no el ID) es lo que autoriza el acceso: sin sesión,
    // sin cuenta del huésped, comparado con hash_equals() para evitar timing
    // attacks, y con expiración para no dejar la URL vigente indefinidamente.
    if (
        $fila
        && $fila['token_confirmacion'] !== null
        && hash_equals($fila['token_confirmacion'], $token)
        && $fila['token_expira_at'] !== null
        && strtotime($fila['token_expira_at']) > time()
    ) {
        $solicitud = $fila;
    }
}

if (!$solicitud) {
    // Mismo mensaje para "no existe" y "token inválido/expirado": no revela
    // si el ID corresponde a una solicitud real.
    http_response_code(404);
    die('Solicitud no encontrada.');
}

$stmt = $pdo->prepare('SELECT id, username, whatsapp FROM users WHERE id = ?');
$stmt->execute([$solicitud['user_id']]);
$propietarioCuenta = $stmt->fetch();

$codigo = 'SOL-' . str_pad((string) $solicitud['id'], 6, '0', STR_PAD_LEFT);
$pageTitle = 'Solicitud enviada';
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · <?= e(brand_name()) ?></title>
<link rel="icon" type="image/png" href="assets/img/favicon.png">
<link rel="stylesheet" href="assets/css/style.css?v=<?= e(asset_version()) ?>">
<?php require __DIR__ . '/includes/brand_style.php'; ?>
<?php if (portada_visual()): ?>
<link rel="stylesheet" href="assets/css/publico.css?v=<?= e((string) (@filemtime(__DIR__ . '/assets/css/publico.css') ?: time())) ?>">
<?= estilo_publico() ?>
<?php endif; ?>
</head>
<body class="ne-body<?= portada_visual() ? ' pub-mixto' : '' ?>">
<?php if (portada_visual()) { $pubSoloCabecera = true; $pubActual = ''; require __DIR__ . '/includes/pub_header.php'; } else { require __DIR__ . '/includes/ne_header.php'; } ?>

<div class="container">
  <div class="ne-confirm">
    <div class="ne-confirm-icon">✓</div>
    <h1>¡Solicitud enviada!</h1>
    <p class="ne-confirm-estado"><span>Pendiente de confirmación</span></p>
    <p style="color:var(--text-secondary);">
      Tu reserva todavía no está confirmada. Revisaremos la disponibilidad y te contactaremos pronto para coordinar el pago; la reserva queda confirmada solo cuando te lo avisemos.
    </p>

    <div class="ne-confirm-summary">
      <div class="fila"><span>Código</span><strong><?= e($codigo) ?></strong></div>
      <div class="fila"><span>Alojamiento</span><strong><?= e($solicitud['apartamento_nombre']) ?></strong></div>
      <?php if ($solicitud['direccion']): ?>
        <div class="fila"><span>Dirección</span><strong><?= e($solicitud['direccion']) ?></strong></div>
      <?php endif; ?>
      <div class="fila">
        <span>Fechas</span>
        <strong><?= e((new DateTime($solicitud['fecha_inicio']))->format('d/m/Y')) ?> — <?= e((new DateTime($solicitud['fecha_fin']))->format('d/m/Y')) ?></strong>
      </div>
      <?php if ($solicitud['huespedes']): ?>
        <div class="fila"><span>Huéspedes</span><strong><?= (int) $solicitud['huespedes'] ?></strong></div>
      <?php endif; ?>
      <?php if ($solicitud['valor_estimado'] !== null): ?>
        <div class="fila"><span>Valor estimado</span><strong><?= formatCOP($solicitud['valor_estimado']) ?></strong></div>
      <?php endif; ?>
    </div>

    <div class="ne-confirm-actions">
      <?php if (!empty($propietarioCuenta['whatsapp'])): ?>
        <a href="<?= e(whatsapp_link($propietarioCuenta['whatsapp'], 'Hola, envié la solicitud ' . $codigo . ' para ' . $solicitud['apartamento_nombre'] . '. Quedo atento a la confirmación.')) ?>" class="btn btn-secondary" target="_blank" rel="noopener">Escríbenos por WhatsApp</a>
      <?php endif; ?>
      <a href="<?= portada_visual() ? 'index.php' : 'reservar.php?u=' . (int) $solicitud['user_id'] ?>" class="btn btn-primary">Volver a <?= e(brand_name()) ?></a>
    </div>
  </div>
</div>

<?php if (portada_visual()): ?><?php require __DIR__ . '/includes/pub_footer.php'; ?></body></html><?php else: ?><?php require __DIR__ . '/includes/ne_footer.php'; ?><?php endif; ?>
