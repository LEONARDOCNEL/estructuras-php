<?php

// Página principal — muestra saludo, fecha y descripción.

include 'includes/header.php';
include 'includes/menu.php';
?>

<main class="container">
  <section class="card">
    <h2>Bienvenido</h2>
    <?php
      // Variable con nombre de ejemplo
      $nombre = "Estudiante";

      // --- Configuración de idioma y zona horaria ---
      
      
      setlocale(LC_TIME, 'es_ES.UTF-8', 'Spanish_Mexico', 'Spanish');
      date_default_timezone_set('America/Mexico_City');

      
      $fecha = strftime("%A, %d de %B de %Y");

      
      $fecha = ucfirst($fecha);
    ?>

    <p>Hola <strong><?= htmlspecialchars($nombre) ?></strong>, bienvenido al mini sitio que demuestra <em>estructuras de control</em> y <em>arreglos</em> en PHP.</p>
    <p>Fecha y hora actual: <strong><?= $fecha ?></strong></p>
    <p>En el menú encontrarás páginas con ejemplos de <strong>condicionales</strong>, <strong>bucles</strong> y <strong>arreglos</strong>.</p>
  </section>

  <section class="cards-grid">
    <div class="small-card">
      <h3>Condicionales</h3>
      <p>Ejemplos con if, else, elseif y switch.</p>
      <a class="btn" href="/condicionales.php">Ver</a>
    </div>

    <div class="small-card">
      <h3>Bucles</h3>
      <p>Ejemplos con for, while y foreach.</p>
      <a class="btn" href="/bucles.php">Ver</a>
    </div>

    <div class="small-card">
      <h3>Arreglos</h3>
      <p>Indexados, asociativos y multidimensionales.</p>
      <a class="btn" href="/arreglos.php">Ver</a>
    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ?>

