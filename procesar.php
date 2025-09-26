<?php
// procesar.php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre   = htmlspecialchars($_POST['nombre']);
    $apellido = htmlspecialchars($_POST['apellido']);
    $ciudad   = htmlspecialchars($_POST['ciudad']);
    $pais     = htmlspecialchars($_POST['pais']);
    $correo   = htmlspecialchars($_POST['correo']);
} else {
    echo "Acceso no permitido.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Datos Recibidos</title>
  <link rel="stylesheet" href="styles2.css">
</head>
<body>
  <div class="respuesta">
    <h2>Gracias por contactarnos 🙌</h2>
    <p><strong>Nombre:</strong> <?= $nombre ?></p>
    <p><strong>Apellido:</strong> <?= $apellido ?></p>
    <p><strong>Ciudad:</strong> <?= $ciudad ?></p>
    <p><strong>País:</strong> <?= $pais ?></p>
    <p><strong>Correo:</strong> <?= $correo ?></p>

    <a href="index.php">Volver al inicio</a>
  </div>
</body>
</html>
