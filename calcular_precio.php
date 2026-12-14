<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=UTF-8');

$apartamentoId = (int) ($_GET['apartamento_id'] ?? 0);
$fechaInicio = is_string($_GET['fecha_inicio'] ?? null) ? $_GET['fecha_inicio'] : '';
$fechaFin = is_string($_GET['fecha_fin'] ?? null) ? $_GET['fecha_fin'] : '';
$huespedes = is_string($_GET['huespedes'] ?? null) && ctype_digit($_GET['huespedes']) ? (int) $_GET['huespedes'] : null;

$respuestaVacia = ['tiene_precio' => false, 'valor_total' => null, 'valor_50' => null];

if ($apartamentoId <= 0
    || DateTime::createFromFormat('Y-m-d', $fechaInicio) === false
    || DateTime::createFromFormat('Y-m-d', $fechaFin) === false
    || $fechaFin <= $fechaInicio
) {
    echo json_encode($respuestaVacia);
    exit;
}

$stmt = $pdo->prepare('SELECT precio_noche, precio_fin_semana, personas_incluidas, precio_persona_adicional, capacidad_huespedes FROM apartamentos WHERE id = ?');
$stmt->execute([$apartamentoId]);
$apartamento = $stmt->fetch();

if (!$apartamento) {
    echo json_encode($respuestaVacia);
    exit;
}

$stmt = $pdo->prepare('SELECT fecha_inicio, fecha_fin, precio_noche FROM temporadas_precio WHERE apartamento_id = ? ORDER BY fecha_inicio ASC');
$stmt->execute([$apartamentoId]);
$temporadas = $stmt->fetchAll();

if ($huespedes !== null && $apartamento['capacidad_huespedes'] !== null && $huespedes > (int) $apartamento['capacidad_huespedes']) {
    $huespedes = (int) $apartamento['capacidad_huespedes'];
}
$valorTotal = valor_estadia_apartamento($apartamento, $fechaInicio, $fechaFin, $temporadas, $huespedes);

if ($valorTotal === null) {
    echo json_encode($respuestaVacia);
    exit;
}

echo json_encode([
    'tiene_precio' => true,
    'valor_total' => $valorTotal,
    'valor_50' => round($valorTotal * 0.5, 2),
]);
exit;
