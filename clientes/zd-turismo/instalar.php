<?php
// Instalador de un solo uso de ZD Turismo.
// - Solo funciona mientras no exista config.php.
// - Se conecta únicamente a una base de datos de ESTE servidor (localhost),
//   así que hace falta tener el usuario y la contraseña de una base de la cuenta.
// - Crea las tablas (db/schema.sql), escribe config.php y se borra a sí mismo.
declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');

$raiz = __DIR__;
$rutaConfig = $raiz . '/config.php';
$rutaPlantilla = $raiz . '/db/config.zd.plantilla.php';
$rutaSchema = $raiz . '/db/schema.sql';

function h(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

if (is_file($rutaConfig)) {
    http_response_code(404);
    @unlink(__FILE__);
    exit('No encontrado.');
}

$error = '';
$listo = false;
$nombre = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim((string) ($_POST['db_nombre'] ?? ''));
    $usuario = trim((string) ($_POST['db_usuario'] ?? ''));
    $clave = (string) ($_POST['db_clave'] ?? '');

    if (!preg_match('/^[A-Za-z0-9_]{1,64}$/', $nombre) || !preg_match('/^[A-Za-z0-9_]{1,64}$/', $usuario) || $clave === '') {
        $error = 'Escribe el nombre de la base, el usuario y la contraseña tal como aparecen en hPanel (solo letras, números y _).';
    } else {
        try {
            $pdo = new PDO('mysql:host=localhost;dbname=' . $nombre . ';charset=utf8mb4', $usuario, $clave, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            $existentes = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
            if ($existentes) {
                $error = 'Esa base de datos ya tiene tablas. Usa una base nueva y vacía.';
            } else {
                $sql = (string) file_get_contents($rutaSchema);
                foreach (preg_split('/;\s*(\r?\n|$)/', $sql) as $sentencia) {
                    if (trim($sentencia) !== '') {
                        $pdo->exec($sentencia);
                    }
                }
                $config = strtr((string) file_get_contents($rutaPlantilla), [
                    "'__DB_NAME__'" => var_export($nombre, true),
                    "'__DB_USER__'" => var_export($usuario, true),
                    "'__DB_PASS__'" => var_export($clave, true),
                ]);
                if (file_put_contents($rutaConfig, $config, LOCK_EX) === false) {
                    $error = 'Las tablas se crearon, pero no se pudo escribir config.php. Revisa los permisos de la carpeta.';
                } else {
                    @chmod($rutaConfig, 0640);
                    @unlink($rutaPlantilla);
                    @unlink(__FILE__);
                    $listo = true;
                }
            }
        } catch (Throwable $e) {
            $error = 'No se pudo conectar con esos datos. Revisa el nombre de la base, el usuario y la contraseña.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Instalar ZD Turismo</title>
<style>
  body { font-family: system-ui, sans-serif; background: #F4F8F9; color: #0B3142; margin: 0; padding: 32px 16px; }
  main { max-width: 440px; margin: 0 auto; background: #fff; border-radius: 14px; padding: 28px; box-shadow: 0 8px 24px rgba(11,49,66,.1); }
  h1 { font-size: 22px; margin: 0 0 8px; }
  p { line-height: 1.5; }
  label { display: block; font-weight: 600; font-size: 14px; margin: 16px 0 6px; }
  input { width: 100%; box-sizing: border-box; padding: 11px 12px; border: 1.5px solid #cfdde2; border-radius: 8px; font-size: 15px; }
  button, .btn { display: inline-block; margin-top: 22px; width: 100%; padding: 12px; border: 0; border-radius: 8px; background: #087F8C; color: #fff; font-size: 16px; font-weight: 700; text-align: center; text-decoration: none; cursor: pointer; }
  .error { background: #FDECEC; color: #8A1C1C; padding: 10px 12px; border-radius: 8px; }
  small { color: #557; }
</style>
</head>
<body>
<main>
<?php if ($listo): ?>
  <h1>Instalación lista</h1>
  <p>Las tablas están creadas y la configuración quedó guardada en el servidor. Este instalador ya se borró.</p>
  <p>Ahora crea tu cuenta de administrador. Después de esta primera cuenta, el registro queda cerrado.</p>
  <a class="btn" href="register.php">Crear mi cuenta</a>
<?php else: ?>
  <h1>Instalar ZD Turismo</h1>
  <p>Escribe los datos de la base de datos MySQL que creaste en hPanel para este sitio. La contraseña solo se guarda en el servidor.</p>
  <?php if ($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
  <form method="post" autocomplete="off">
    <label for="db_nombre">Nombre de la base de datos</label>
    <input id="db_nombre" name="db_nombre" required value="<?= h($nombre) ?>" placeholder="u000000000_zdturismo">
    <label for="db_usuario">Usuario de la base de datos</label>
    <input id="db_usuario" name="db_usuario" required value="<?= h($usuario) ?>" placeholder="u000000000_zdadmin">
    <label for="db_clave">Contraseña de la base de datos</label>
    <input id="db_clave" name="db_clave" type="password" required>
    <button type="submit">Instalar</button>
  </form>
  <p><small>Usa una base nueva y vacía. Este instalador se borra solo al terminar.</small></p>
<?php endif; ?>
</main>
</body>
</html>
