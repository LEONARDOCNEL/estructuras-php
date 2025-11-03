<?php

// Ejemplos de if, else, elseif y switch
include 'includes/header.php';
include 'includes/menu.php';
?>
<main class="container">
  <section class="card">
    <h2>Condicionales en PHP</h2>

    <?php
      // Ejemplo 1: if / else / elseif
      $nota = 7; 

      //  usamos if/elseif/else para decidir el mensaje según la nota
      if ($nota >= 9) {
        $mensajeNota = "Excelente (A)";
      } elseif ($nota >= 7) {
        $mensajeNota = "Bueno (B)";
      } elseif ($nota >= 5) {
        $mensajeNota = "Suficiente (C)";
      } else {
        $mensajeNota = "Insuficiente (F)";
      }
    ?>
    <p>Nota: <strong><?= $nota ?></strong> — Resultado: <strong><?= $mensajeNota ?></strong></p>

    <hr>

    <?php
      // Ejemplo 2: decisiones usando valores de un arreglo
      $usuario = [
        'nombre' => 'María',
        'edad' => 20,
        'rol' => 'estudiante' 
      ];

      // if anidado simple
      if ($usuario['edad'] >= 18) {
        $mayorEdad = true;
      } else {
        $mayorEdad = false;
      }
    ?>
    <p>Usuario: <strong><?= htmlspecialchars($usuario['nombre']) ?></strong> — Mayor de edad: <strong><?= $mayorEdad ? 'Sí' : 'No' ?></strong></p>

    <hr>

    <?php
      // Ejemplo 3: switch
      $rol = $usuario['rol'];

      switch ($rol) {
        case 'admin':
          $permiso = "Acceso total";
          break;
        case 'estudiante':
          $permiso = "Acceso a materiales";
          break;
        case 'invitado':
          $permiso = "Acceso limitado";
          break;
        default:
          $permiso = "Rol desconocido";
      }
    ?>
    <p>Rol: <strong><?= htmlspecialchars($rol) ?></strong> — Permiso: <strong><?= $permiso ?></strong></p>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
