<?php


include 'includes/header.php';
include 'includes/menu.php';
?>
<main class="container">
  <section class="card">
    <h2>Arreglos en PHP</h2>

    <?php
      // 1) Arreglo indexado
      $frutas = ["Manzana", "Platano", "Naranja"];
      echo "<h3>Arreglo indexado</h3>";
      echo "<p>Tamaño: <strong>" . count($frutas) . "</strong></p>";
      echo "<ul class='list'>";
      foreach ($frutas as $f) {
        echo "<li>" . htmlspecialchars($f) . "</li>";
      }
      echo "</ul>";

      // 2) Arreglo asociativo
      $persona = [
        "nombre" => "Carlos",
        "edad" => 30,
        "email" => "carlos@example.com"
      ];
      echo "<h3>Arreglo asociativo</h3>";
      echo "<ul class='list'>";
      foreach ($persona as $key => $value) {
        echo "<li>" . htmlspecialchars($key) . ": " . htmlspecialchars($value) . "</li>";
      }
      echo "</ul>";

      // 3) Arreglo multidimensional (lista de personas)
      $personas = [
        ["nombre" => "Ana", "edad" => 25],
        ["nombre" => "Luis", "edad" => 17],
        ["nombre" => "Sofía", "edad" => 22],
      ];

      echo "<h3>Arreglo multidimensional</h3>";
      echo "<table class='table'>";
      echo "<thead><tr><th>Nombre</th><th>Edad</th><th>Mayor de edad</th></tr></thead>";
      echo "<tbody>";
      foreach ($personas as $p) {
        // Uso de condicional adentro de recorrido de arreglo
        $mayor = $p['edad'] >= 18 ? 'Sí' : 'No';
        echo "<tr>";
        echo "<td>" . htmlspecialchars($p['nombre']) . "</td>";
        echo "<td>" . htmlspecialchars($p['edad']) . "</td>";
        echo "<td>" . $mayor . "</td>";
        echo "</tr>";
      }
      echo "</tbody></table>";
    ?>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
