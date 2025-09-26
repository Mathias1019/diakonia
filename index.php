<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Diakonía</title>
  <link rel="stylesheet" href="styles.css">
  <!-- Font Awesome para iconos -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

  <!-- Barra de navegación -->
  <nav>
    <div class="logo">
      <img src="santos/vuélvelo blanco todo-Photoroom.png" alt="Logo Diakonía">
    </div>

    <!-- Botón hamburguesa -->
    <div class="menu-toggle" id="menu-toggle">
      <i class="fas fa-bars"></i>
    </div>

    <div class="menu" id="menu">
  <a href="quienes.html">Quiénes Somos</a>
  <a href="#pureza">La Pureza</a>
  <a href="#santos">Santos y Beatos</a>
  <a href="#recursos">Recursos</a>
  <a href="contacto.php">Contáctanos</a> 
</div>
  </nav>

  <!-- Encabezado con banner -->
  <header>
    <div class="header-content">
      <h1>Diakonía</h1>
      <p>Jóvenes al servicio de la Pureza y el Amor Verdadero</p>
    </div>
  </header>

  <!-- Sección Pureza -->
  <section id="pureza">
    <h2>La Virtud de la Pureza</h2>
    <p>
    "La pureza no es ausencia, sino presencia: es el reflejo del amor verdadero que habita en un corazón libre y transparente."
    </p>
  </section>

  <!-- Sección Santos y Beatos -->
  <section id="santos">
    <h2>Santos</h2>
    <div class="cards">

      <div class="card" data-quote="El perdón es la más grande muestra de amor.">
        <img src="santos/goretti.jpg" alt="Santa María Goretti">
        <h3>Santa María Goretti</h3>
        <p>Testigo de fe y valentía en la adversidad</p>
        <a href="goretti.html" class="btn">Ver más</a>
      </div>

      <div class="card" data-quote="La Eucaristía es mi autopista hacia el Cielo.">
        <img src="santos/acutis.jpg" alt="San Carlo Acutis">
        <h3>San Carlo Acutis</h3>
        <p>Modelo de fe juvenil en el mundo digital.</p>
        <a href="acutis.html" class="btn">Ver más</a>
      </div>

      <div class="card" data-quote="El que quiera amar a Dios, debe amar la pureza.">
        <img src="santos/gonzaga.jpg" alt="San Luis Gonzaga">
        <h3>San Luis Gonzaga</h3>
        <p>Vivió la fe con entrega y servicio</p>
        <a href="gonzaga.html" class="btn">Ver más</a>
      </div>

      <div class="card" data-quote="Vivir sin fe, sin un patrimonio que defender, sin sostener en una lucha continua la verdad, no es vivir.">
        <img src="santos/frazzati.jpg" alt="San Pier Giorgio Frassati">
        <h3>San Pier Giorgio Frassati</h3>
        <p>Apóstol de la montaña y de la amistad</p>
        <a href="frassati.html" class="btn">Ver más</a>
      </div>

    </div>

    <p id="quote-box" class="quote-box"></p>
  </section>

  <!-- Sección Recursos -->
  <section id="recursos">
    <h2>Recursos para Jóvenes</h2>
    <p>
      Aquí encontrarás oraciones, reflexiones, consejos prácticos y materiales que te ayudarán a vivir la pureza en tu día a día.
    </p>
  </section>

  <!-- Sección Contacto -->
  <section id="contacto">
    <h2>Contacto</h2>
    <p>¿Quieres unirte a nuestra comunidad o recibir más información?</p>
    <p>Escríbenos a: <a href="mailto:diakonia@example.com">diakonia@example.com</a></p>

    <!-- Ícono Instagram -->
    <div class="social">
      <a href="https://www.instagram.com/diakonia_mjs?igsh=MXdzcHk4eHpnNjA3Mg==" target="_blank" aria-label="Instagram">
        <i class="fab fa-instagram"></i>
      </a>
    </div>
  </section>

  <!-- Botón para subir -->
  <button id="btnTop" title="Volver arriba">⬆</button>

  <!-- Footer -->
  <footer>
    <p>© 2025 Diakonía - Jóvenes para la Pureza</p>
  </footer>

  <!-- Script JS -->
  <script src="script.js"></script>
</body>
</html>
