<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/config/conectar.php';
require_once __DIR__ . '/../src/datos/LibroDAO.php';
require_once __DIR__ . '/../src/funciones.php';
try {
    $dao = new LibroDAO(conectar());
    $libros = $dao->obtenerTodos();
} catch (AccesoDatosException $e) {
    http_response_code(503);
    echo '<h1>Servicio no disponible</h1><p>Intenta más tarde.</p>';
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Catálogo de libros</title>
  <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
  <header><h1>Catálogo de libros</h1></header>
  <nav><a href="libros.php">Inicio</a></nav>
  <main class="rejilla">
    <?php foreach ($libros as $libro): ?>
      <article class="tarjeta">
        <h2><?= escapar($libro->obtenerTitulo()) ?></h2>
        <p><?= escapar($libro->obtenerGenero()) ?></p>
        <p><?= escapar($libro->obtenerSinopsis()) ?></p>
        <p class="precio">$<?= number_format($libro->obtenerPrecio(), 2) ?></p>
        <p><?= $libro->estaAgotado() ? 'Agotado' : 'Ejemplares: ' . $libro->obtenerEjemplares() ?></p>
        <a href="libro-detalle.php?id=<?= $libro->obtenerId() ?>">Ver detalle</a>
      </article>
    <?php endforeach; ?>
  </main>
  <footer><p>Librería Páginas</p></footer>
</body>
</html>