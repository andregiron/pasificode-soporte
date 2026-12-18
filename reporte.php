<?php
require 'conexion.php';

// Mes elegido, en formato AAAA-MM. Si no es válido, usa el mes actual.
$mes = $_GET['mes'] ?? date('Y-m');
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mes)) { $mes = date('Y-m'); }
$desde = "$mes-01 00:00:00";
$hasta = date('Y-m-d H:i:s', strtotime("$desde +1 month"));

// Cuántas solicitudes hay en cada estado
$sql = $db->prepare('SELECT estado, COUNT(*) AS total FROM solicitudes
                     WHERE creada >= ? AND creada < ? GROUP BY estado');
$sql->bind_param('ss', $desde, $hasta);
$sql->execute();
$porEstado = array_column($sql->get_result()->fetch_all(MYSQLI_ASSOC), 'total', 'estado');

// Cuántas solicitudes hay por tipo de equipo
$sql = $db->prepare('SELECT e.tipo, COUNT(*) AS total FROM solicitudes s
                     JOIN equipos e ON e.id = s.equipo_id
                     WHERE s.creada >= ? AND s.creada < ? GROUP BY e.tipo');
$sql->bind_param('ss', $desde, $hasta);
$sql->execute();
$porTipo = $sql->get_result();

// Detalle de cada servicio
$sql = $db->prepare('SELECT s.creada, c.nombre, e.tipo, e.descripcion, s.problema, s.solucion, s.estado
                     FROM solicitudes s
                     JOIN equipos e ON e.id = s.equipo_id
                     JOIN clientes c ON c.id = e.cliente_id
                     WHERE s.creada >= ? AND s.creada < ? ORDER BY s.creada');
$sql->bind_param('ss', $desde, $hasta);
$sql->execute();
$detalle = $sql->get_result();
$total = array_sum($porEstado);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reporte | Pasificode Soporte</title>
<style>
  body { font-family: system-ui, sans-serif; max-width: 760px; margin: auto; padding: 16px; color: #102a3a; }
  h1 { border-bottom: 4px solid #0b7285; padding-bottom: 8px; }
  input, button { font: inherit; padding: 10px; }
  button { background: #0b7285; color: #fff; border: 0; cursor: pointer; }
  table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
  th, td { text-align: left; padding: 8px; border-bottom: 1px solid #ccd; vertical-align: top; }
  @media print { form, a { display: none; } }
</style>
</head>
<body>
<p><a href="index.php">Volver a clientes</a></p>
<h1>Reporte mensual</h1>
<form method="get">
  <input type="month" name="mes" value="<?= e($mes) ?>">
  <button>Ver reporte</button>
</form>
<h2>Resumen de <?= e($mes) ?>: <?= (int) $total ?> solicitudes</h2>
<table>
  <tr><th>Estado</th><th>Cantidad</th></tr>
  <?php foreach (['Pendiente', 'En proceso', 'Terminada'] as $est): ?>
  <tr><td><?= e($est) ?></td><td><?= (int) ($porEstado[$est] ?? 0) ?></td></tr>
  <?php endforeach; ?>
</table>
<table>
  <tr><th>Tipo de equipo</th><th>Cantidad</th></tr>
  <?php foreach ($porTipo as $t): ?>
  <tr><td><?= e($t['tipo']) ?></td><td><?= (int) $t['total'] ?></td></tr>
  <?php endforeach; ?>
</table>
<h2>Detalle</h2>
<table>
  <tr><th>Fecha</th><th>Cliente</th><th>Equipo</th><th>Problema y solución</th><th>Estado</th></tr>
  <?php foreach ($detalle as $d): ?>
  <tr>
    <td><?= e(substr($d['creada'], 0, 10)) ?></td>
    <td><?= e($d['nombre']) ?></td>
    <td><?= e($d['tipo']) ?>: <?= e($d['descripcion']) ?></td>
    <td><?= e($d['problema']) ?><br><em><?= e($d['solucion']) ?></em></td>
    <td><?= e($d['estado']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
</body>
</html>
