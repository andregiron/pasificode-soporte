<?php
require 'conexion.php';

$id = (int) ($_GET['equipo'] ?? 0);
$sql = $db->prepare('SELECT cliente_id, tipo, descripcion FROM equipos WHERE id = ?');
$sql->bind_param('i', $id);
$sql->execute();
$equipo = $sql->get_result()->fetch_assoc();
if (!$equipo) { exit('Equipo no encontrado. <a href="index.php">Volver</a>'); }

$estados = ['Pendiente', 'En proceso', 'Terminada'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['solicitud'])) {   // actualizar una solicitud
        $solicitud = (int) $_POST['solicitud'];
        $estado = $_POST['estado'] ?? '';
        $solucion = trim($_POST['solucion'] ?? '');
        if (in_array($estado, $estados, true)) {
            $sql = $db->prepare('UPDATE solicitudes SET estado = ?, solucion = ? WHERE id = ? AND equipo_id = ?');
            $sql->bind_param('ssii', $estado, $solucion, $solicitud, $id);
            $sql->execute();
        }
    } else {                            // crear una solicitud
        $problema = trim($_POST['problema'] ?? '');
        if ($problema !== '') {
            $sql = $db->prepare('INSERT INTO solicitudes (equipo_id, problema) VALUES (?, ?)');
            $sql->bind_param('is', $id, $problema);
            $sql->execute();
        }
    }
    header("Location: solicitudes.php?equipo=$id");
    exit;
}

$sql = $db->prepare('SELECT * FROM solicitudes WHERE equipo_id = ? ORDER BY id DESC');
$sql->bind_param('i', $id);
$sql->execute();
$solicitudes = $sql->get_result();
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Solicitudes | Pasificode Soporte</title>
<style>
  body { font-family: system-ui, sans-serif; max-width: 760px; margin: auto; padding: 16px; color: #102a3a; }
  h1 { border-bottom: 4px solid #0b7285; padding-bottom: 8px; }
  textarea, select, button { font: inherit; padding: 10px; margin: 4px 0; width: 100%; box-sizing: border-box; }
  button { background: #0b7285; color: #fff; border: 0; cursor: pointer; }
  section { border-top: 1px solid #ccd; padding: 12px 0; }
</style>
</head>
<body>
<p><a href="equipos.php?cliente=<?= (int) $equipo['cliente_id'] ?>">Volver a equipos</a></p>
<h1><?= e($equipo['tipo']) ?>: <?= e($equipo['descripcion']) ?></h1>
<form method="post">
  <textarea name="problema" placeholder="Describe el problema" required></textarea>
  <button>Crear solicitud</button>
</form>
<h2>Historial</h2>
<?php foreach ($solicitudes as $s): ?>
<section>
  <p><strong><?= e($s['creada']) ?></strong><br><?= e($s['problema']) ?></p>
  <form method="post">
    <input type="hidden" name="solicitud" value="<?= (int) $s['id'] ?>">
    <select name="estado">
      <?php foreach ($estados as $est): ?>
      <option <?= $est === $s['estado'] ? 'selected' : '' ?>><?= e($est) ?></option>
      <?php endforeach; ?>
    </select>
    <textarea name="solucion" placeholder="Solución aplicada"><?= e($s['solucion']) ?></textarea>
    <button>Guardar cambios</button>
  </form>
</section>
<?php endforeach; ?>
</body>
</html>
