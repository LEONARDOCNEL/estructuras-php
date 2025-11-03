<?php

// Marca la página activa consultando el nombre del script actual.
$current = basename($_SERVER['PHP_SELF']);
?>
<nav class="main-nav">
  <ul>
    <li><a href="/index.php" class="<?= $current === 'index.php' ? 'active' : '' ?>">Inicio</a></li>
    <li><a href="/condicionales.php" class="<?= $current === 'condicionales.php' ? 'active' : '' ?>">Condicionales</a></li>
    <li><a href="/bucles.php" class="<?= $current === 'bucles.php' ? 'active' : '' ?>">Bucles</a></li>
    <li><a href="/arreglos.php" class="<?= $current === 'arreglos.php' ? 'active' : '' ?>">Arreglos</a></li>
  </ul>
</nav>

