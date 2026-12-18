<?php
require 'conexion.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');

    if ($nombre === '' || $telefono === '') {
        $error = 'Escribe el nombre y el teléfono.';
    } else {
        // Consulta preparada: protege contra inyección SQL
        $sql = $db->prepare('INSERT INTO clientes (nombre, telefono, direccion) VALUES (?, ?, ?)');
        $sql->bind_param('sss', $nombre, $telefono, $direccion);
        $sql->execute();
        header('Location: index.php'); // evita guardar dos veces al recargar
        exit;
    }
}
$clientes = $db->query('SELECT * FROM clientes ORDER BY nombre');
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pasificode Soporte</title>
<style>
  body { font-family: system-ui, sans-serif; max-width: 760px; margin: auto; padding: 16px; color: #102a3a; }
  h1 { border-bottom: 4px solid #0b7285; padding-bottom: 8px; }
  input, button { font: inherit; padding: 10px; margin: 4px 0; width: 100%; box-sizing: border-box; }
  button { background: #0b7285; color: #fff; border: 0; cursor: pointer; }
  table { width: 100%; border-collapse: collapse; }
  th, td { text-align: left; padding: 8px; border-bottom: 1px solid #ccd; }
  .error { color: #b02a37; }
</style>
</head>
<body>
<h1>Pasificode Soporte</h1>
<p><a href="reporte.php">Ver reporte mensual</a></p>
<h2>Nuevo cliente</h2>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post">
  <input name="nombre" placeholder="Nombre" maxlength="100" required>
  <input name="telefono" placeholder="Teléfono" maxlength="20" required>
  <input name="direccion" placeholder="Dirección" maxlength="150">
  <button>Guardar cliente</button>
</form>
<h2>Clientes</h2>
<table>
  <tr><th>Nombre</th><th>Teléfono</th><th>Dirección</th><th></th></tr>
  <?php foreach ($clientes as $c): ?>
  <tr><td><?= e($c['nombre']) ?></td><td><?= e($c['telefono']) ?></td><td><?= e($c['direccion']) ?></td><td><a href="equipos.php?cliente=<?= (int) $c['id'] ?>">Ver equipos</a></td></tr>
  <?php endforeach; ?>
</table>
</body>
</html>
