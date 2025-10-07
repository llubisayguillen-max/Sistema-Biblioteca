<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'administrador') {
    header("Location: ../../index.php");
    exit;
}
$usuario = $_SESSION['usuario'];

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../clases/Libro.php';

$db = (new Database())->connect();


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../../styles/styles-dashboard.css">
</head>
<body>

<div class="container-fluid bg-franja mb-4">
    <div class="d-flex justify-content-between align-items-center px-4">
        <h1 class= "fs-1 fw-bold">BIBLIOTECA ESCOLAR</h1>
        <a href="../../logout.php" class="btn btn-danger">Cerrar sesión</a>
    </div>
</div>


<div class="container mt-4">
    <div class="mb-4">
        <h4>Bienvenido, <?= htmlspecialchars($usuario['nombre']) ?> (Administrador)</h4>
        <p class="text-muted"><?= htmlspecialchars($usuario['email']) ?></p>
    </div>

    <div class="mt-3">
        <a href="../../libros/listar.php" class="btn btn-primary mb-2 fs-5 fw-bold"><i class="bi bi-book"></i> Gestionar libros</a>
    </div>
    <div>
        <a href="../../usuarios/listar.php" class="btn btn-success mb-4 fs-5 fw-bold"><i class="bi bi-person-gear"></i> Gestionar usuarios</a>
    </div>
    </div>

    <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">
    <div class="carousel-inner">
        <div class="carousel-item active">
        <img src="../../assets/images/carru2.png" class="d-block w-100" alt="..." style="height:400px; object-fit:cover;">
        </div>
        <div class="carousel-item">
        <img src="../../assets/images/carru1.png" class="d-block w-100" alt="..." style="height:400px; object-fit:cover;">
        </div>
        <div class="carousel-item">
        <img src="../../assets/images/carru3.png" class="d-block w-100" alt="..." style="height:400px; object-fit:cover;">
        </div>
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
