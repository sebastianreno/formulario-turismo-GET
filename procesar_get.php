<?php
// procesar_get.php

// Recibir datos enviados con GET
$nombre = $_GET['nombre'] ?? '';
$descripcion = $_GET['descripcion'] ?? '';
$provincia = $_GET['provincia'] ?? '';
$tipo = $_GET['tipo'] ?? '';
$servicios = $_GET['servicios'] ?? [];
$correo = $_GET['correo'] ?? '';
$fecha = $_GET['fecha'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Datos recibidos (GET)</title>
  <style>
    body { font-family: Arial; background-color: #f8f9fa; margin: 40px; }
    h1 { color: #0d6efd; }
    div { background: white; padding: 20px; border-radius: 10px; width: 600px; }
  </style>
</head>
<body>
  <h1>Datos recibidos mediante GET</h1>
  <div>
    <p><strong>Nombre:</strong> <?= htmlspecialchars($nombre) ?></p>
    <p><strong>Descripción:</strong> <?= htmlspecialchars($descripcion) ?></p>
    <p><strong>Provincia:</strong> <?= htmlspecialchars($provincia) ?></p>
    <p><strong>Tipo de turismo:</strong> <?= htmlspecialchars($tipo) ?></p>
    <p><strong>Servicios:</strong> <?= implode(', ', $servicios) ?></p>
    <p><strong>Correo:</strong> <?= htmlspecialchars($correo) ?></p>
    <p><strong>Fecha de registro:</strong> <?= htmlspecialchars($fecha) ?></p>
    <p><strong>Nota:</strong> La carga de archivos no es compatible con el método GET.</p>
    <a href="index.html">← Volver al formulario</a>
  </div>
</body>
</html>
