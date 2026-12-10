<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/config/conectar.php';
require_once __DIR__ . '/../src/datos/LibroDAO.php';
require_once __DIR__ . '/../src/funciones.php';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
try {
    $dao = new LibroDAO(conectar());
    $libro = $dao->buscarPorId($id);
} catch (AccesoDatosException $e) {
    http_response_code(503);
    echo '<h1>Servicio no disponible</h1><p>Intenta más tarde.</p>';
    exit;
} catch (RuntimeException $e) {
    http_response_code(404);
    echo '<h1>Libro no encontrado</h1><p>Ese id no existe.</p><a href="libros.php">Volver al listado</a>';
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= escapar($libro->obtenerTitulo()) ?></title>
  <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
  <header><h1><?= escapar($libro->obtenerTitulo()) ?></h1></header>
  <main>
    <p>Género: <?= escapar($libro->obtenerGenero()) ?></p>
    <p><?= escapar($libro->obtenerSinopsis()) ?></p>
    <p class="precio">$<?= number_format($libro->obtenerPrecio(), 2) ?></p>
    <p><?= $libro->estaAgotado() ? 'Agotado' : 'Ejemplares: ' . $libro->obtenerEjemplares() ?></p>
    <a href="libros.php">Volver al listado</a>
  </main>
</body>
</html>