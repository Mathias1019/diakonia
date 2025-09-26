<?php
// contacto.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contacto - Diakonía</title>
  <link rel="stylesheet" href="styles2.css">
</head>
<body>

  <!-- Barra de navegación -->
  <nav>
    <div class="logo">
      <img src="santos/vuélvelo blanco todo-Photoroom.png" alt="Logo Diakonía">
    </div>
    <div class="menu" id="menu">
      <a href="index.php">Inicio</a>
      <a href="quienes.php">Quiénes Somos</a>
    </div>
  </nav>

  <!-- Sección de Formulario -->
  <section id="contacto" class="formulario">
    <h2>Formulario de Contacto</h2>
    <p>Completa los datos y nos pondremos en contacto contigo.</p>

    <form action="procesar.php" method="POST">
      <label for="nombre">Nombre *</label>
      <input type="text" id="nombre" name="nombre" required>

      <label for="apellido">Apellido *</label>
      <input type="text" id="apellido" name="apellido" required>

      <label for="ciudad">Ciudad *</label>
      <input type="text" id="ciudad" name="ciudad" required>

      <label for="pais">País</label>
      <select id="pais" name="pais">
        <option value="Perú">Perú</option>
        <option value="México">México</option>
        <option value="Italia">Italia</option>
        <option value="España">España</option>
        <option value="Otro">Otro</option>
      </select>

      <label for="correo">Correo electrónico *</label>
      <input type="email" id="correo" name="correo" required>

      <button type="submit" class="btn">Enviar</button>
    </form>
  </section>

  <!-- Footer -->
  <footer>
    <p>© 2025 Diakonía - Jóvenes para la Pureza</p>
  </footer>

</body>
</html>
