<?php 
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'usuario') {
    header("Location: ../../index.php");
    exit;
}
$usuario = $_SESSION['usuario'];

require_once '../../config/database.php';
require_once '../../clases/Libro.php';

$db = (new Database())->connect();
$libroObj = new Libro($db);
$libros = $libroObj->getAll()->fetchAll();
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../../styles/styles-dashboard.css">
</head>
<body class="bg-light">

<div class="container-fluid bg-franja mb-4">
    <div class="d-flex justify-content-between align-items-center px-4">
        <h1 class= "fs-1 fw-bold">BIBLIOTECA ESCOLAR</h1>
        <a href="../../logout.php" class="btn btn-danger">Cerrar sesión</a>
    </div>
</div>

<div class="container">
    <div class="mb-4">
        <h4>Bienvenido, <?= htmlspecialchars($usuario['nombre']) ?> (Usuario)</h4>
        <p class="text-muted"><?= htmlspecialchars($usuario['email']) ?></p>
    </div>

    <h5 class="mb-4 fs-3 fw-bold">LIBROS DISPONIBLES</h5>
    <div class="row row-cols-1 row-cols-md-4 g-4">
        <?php foreach ($libros as $libro): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <?php 
                    $rutaImg = '../../assets/images/' . $libro['imagen'];
                    if (!empty($libro['imagen']) && file_exists($rutaImg)):
                        $rutaImgUrl = '../../assets/images/' . rawurlencode($libro['imagen']);
                    ?>
                        <img src="<?= $rutaImgUrl ?>" class="card-img-top" alt="<?= htmlspecialchars($libro['titulo']) ?>">
                    <?php else: ?>
                        <div class="card-img-top d-flex align-items-center justify-content-center bg-secondary text-white" style="height:200px;">
                            Sin imagen
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title bg-white"><?= htmlspecialchars($libro['titulo']) ?></h5>
                        <h6 class="card-title bg-white">Autor: <?= htmlspecialchars($libro['autor']) ?></h6>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<footer class="footer text-white py-3">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-4">
      <h5 class="mb-0">Contacto</h5>
      <a href="#"><i class="bi bi-facebook fs-4 text-primary"></i></a>
      <a href="#"><i class="bi bi-twitter fs-4 text-info"></i></a>
      <a href="#"><i class="bi bi-instagram fs-4 text-danger"></i></a>
      <i class="bi bi-telephone-fill"></i> +54 11 7369-5858
    </div>
    <div>
      <span>&copy; 2025 Biblioteca Escolar. Todos los derechos reservados.</span>
    </div>
  </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
