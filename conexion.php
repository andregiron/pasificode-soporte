<?php
// Datos por defecto de XAMPP (solo para pruebas en tu computador)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('localhost', 'root', '', 'pasificode_soporte');
$db->set_charset('utf8mb4');

// Evita que un texto guardado se ejecute como código en la página
function e($texto) { return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8'); }
