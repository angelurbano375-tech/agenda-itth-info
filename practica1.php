<?php
// Archivo de prueba del Paso 6 (Unidad 5): comprobar comportamiento de PHP en GitHub Pages
$sistema   = "AGENDA-ITTH";
$version   = 1.0;
$usuarios  = 25;

define("INSTITUTO", "Instituto Tecnológico de Tehuacán");

$citasPorUsuario = 4;
$totalCitas = $usuarios * $citasPorUsuario;

date_default_timezone_set("America/Mexico_City");
$hoy = date("d/m/Y H:i");
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Práctica 1</title></head>
<body>
  <h1><?php echo $sistema . " v" . $version; ?></h1>
  <p><?= INSTITUTO ?></p>
  <p>Usuarios registrados: <?= $usuarios ?></p>
  <p>Total estimado de citas: <?= $totalCitas ?></p>
  <p>Fecha del servidor: <?= $hoy ?></p>
  <p>Tipo de $version: <?= gettype($version) ?></p>
</body>
</html>
