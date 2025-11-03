<?php

// Ejemplos de for, while y foreach para recorrer listas
include 'includes/header.php';
include 'includes/menu.php';
?>
<main class="container">
  <section class="card">
    <h2>Bucles en PHP</h2>

    <?php
      // Arreglo de ejemplo
      $colores = ["Rojo", "Azul", "Amarillo", "Verde", "Violeta"];

      // 1) Bucle for — recorrer por índices
      echo "<h3>Ejemplo: for</h3>";
      echo "<ul class='list'>";
      for ($i = 0; $i < count($colores); $i++) {
        // count() devuelve el tamaño del arreglo
        echo "<li>Índice $i: " . htmlspecialchars($colores[$i]) . "</li>";
      }
      echo "</ul>";

      // 2) Bucle while — contar hacia atrás
      echo "<h3>Ejemplo: while</h3>";
      $i = count($colores) - 1;
      echo "<ul class='list'>";
      while ($i >= 0) {
        echo "<li>Índice $i: " . htmlspecialchars($colores[$i]) . "</li>";
        $i--;
      }
      echo "</ul>";

      // 3) Bucle foreach — ideal para arreglos
      echo "<h3>Ejemplo: foreach</h3>";
      echo "<ul class='list'>";
      foreach ($colores as $clave => $valor) {
        echo "<li>Clave $clave → Valor " . htmlspecialchars($valor) . "</li>";
      }
      echo "</ul>";
    ?>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
