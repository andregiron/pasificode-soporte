<?php
require 'conexion.php';

// El cliente llega en la dirección: equipos.php?cliente=1
$id = (int) ($_GET['cliente'] ?? 0);
$sql = $db->prepare('SELECT nombre FROM clientes WHERE id = ?');
$sql->bind_param('i', $id);
$sql->execute();
$cliente = $sql->get_result()->fetch_assoc();
if (!$cliente) { exit('Cliente no encontrado. <a href="index.php">Volver</a>'); }

$tipos = ['Computador', 'Impresora', 'Biométrico', 'Red'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'] ?? '';
    $descripcion = trim($_POST['descripcion'] ?? '');
    if (!in_array($tipo, $tipos, true) || $descripcion === '') {
        $error = 'Elige el tipo y escribe la descripción.';
    } else {
        $sql = $db->prepare('INSERT INTO equipos (cliente_id, tipo, descripcion) VALUES (?, ?, ?)');
        $sql->bind_param('iss', $id, $tipo, $descripcion);
        $sql->execute();
        header("Location: equipos.php?cliente=$id");
        exit;
    }
}

$sql = $db->prepare('SELECT id, tipo, descripcion FROM equipos WHERE cliente_id = ? ORDER BY id');
$sql->bind_param('i', $id);
$sql->execute();
$equipos = $sql->get_result();
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Equipos | Pasificode Soporte</title>
<style>
  body { font-family: system-ui, sans-serif; max-width: 760px; margin: auto; padding: 16px; color: #102a3a; }
  h1 { border-bottom: 4px solid #0b7285; padding-bottom: 8px; }
  input, select, button { font: inherit; padding: 10px; margin: 4px 0; width: 100%; box-sizing: border-box; }
  button { background: #0b7285; color: #fff; border: 0; cursor: pointer; }
  table { width: 100%; border-collapse: collapse; }
  th, td { text-align: left; padding: 8px; border-bottom: 1px solid #ccd; }
  .error { color: #b02a37; }
</style>
</head>
<body>
<p><a href="index.php">Volver a clientes</a></p>
<h1>Equipos de <?= e($cliente['nombre']) ?></h1>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post">
  <select name="tipo" required>
    <?php foreach ($tipos as $t): ?><option><?= e($t) ?></option><?php endforeach; ?>
  </select>
  <input name="descripcion" placeholder="Marca, modelo o detalle" maxlength="150" required>
  <button>Guardar equipo</button>
</form>
<table>
  <tr><th>Tipo</th><th>Descripción</th><th></th></tr>
  <?php foreach ($equipos as $q): ?>
  <tr><td><?= e($q['tipo']) ?></td><td><?= e($q['descripcion']) ?></td><td><a href="solicitudes.php?equipo=<?= (int) $q['id'] ?>">Ver solicitudes</a></td></tr>
  <?php endforeach; ?>
</table>
</body>
</html>
