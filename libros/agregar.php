<?php
session_start();
if (!isset($_SESSION['usuario']) || !in_array($_SESSION['usuario']['rol'], ['administrador', 'bibliotecario'])) {
    header("Location: ../index.php");
    exit;
}

require_once '../config/database.php';
require_once '../clases/Libro.php';

$mensaje = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = (new Database())->connect();
    $libro = new Libro($db);

    $libro->titulo = trim($_POST['titulo']);
    $libro->autor = trim($_POST['autor']);
    $libro->anio_publicacion = intval($_POST['anio_publicacion']);
    $libro->nro_ejemplar = intval($_POST['nro_ejemplar']);
    $libro->imagen = '';

    if (!empty($_FILES['imagen']['tmp_name'])) {
        $nombreUnico = uniqid() . '-' . $_FILES['imagen']['name'];
        $rutaDestino = "../assets/images/" . $nombreUnico;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
            $libro->imagen = $nombreUnico;
        } else {
            $mensaje = "Error al subir la imagen.";
        }
    }

    if ($libro->create()) {
        header("Location: listar.php");
        exit;
    } else {
        $mensaje = "Error al guardar el libro.";
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Libro</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../styles/styles-dashboard.css">
</head>
<body>

<div class="container-fluid bg-franja mb-4">
    <div class="d-flex justify-content-between align-items-center px-4">
        <h1 class= "fs-1 fw-bold">BIBLIOTECA ESCOLAR</h1>
        <a href="../logout.php" class="btn btn-danger">Cerrar sesión</a>
    </div>
</div>

<div  class="container mt-5 bg-franja">
<h2 class= "fs-2 fw-bold" >Agregar Nuevo Libro</h2>
</div>


    <?php if ($mensaje): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

<div class="container mt-5">
    <div class="card shadow w-85 mx-auto">
        <div class="row g-0 align-items-center">
            <!-- Formulario -->
            <div class="col-md-8 p-4">
                <?php if ($mensaje): ?>
                    <div class="alert alert-warning"><?= htmlspecialchars($mensaje) ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" class="row g-4">
                    <div class="col-md-6">
                        <label for="titulo" class="form-label fw-bold">Título *</label>
                        <input type="text" name="titulo" id="titulo" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="autor" class="form-label fw-bold">Autor *</label>
                        <input type="text" name="autor" id="autor" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label for="anio_publicacion" class="form-label fw-bold">Año *</label>
                        <input type="number" name="anio_publicacion" id="anio_publicacion" class="form-control" required min="1500" max="2025">
                    </div>

                    <div class="col-md-4">
                        <label for="nro_ejemplar" class="form-label fw-bold">Ejemplares *</label>
                        <input type="number" name="nro_ejemplar" id="nro_ejemplar" class="form-control" required min="1">
                    </div>

                    <div class="col-md-4">
                        <label for="imagen" class="form-label fw-bold">Imagen (opcional)</label>
                        <input type="file" name="imagen" id="imagen" class="form-control" accept="image/*">
                    </div>

                    <div class="col-12 d-flex justify-content-center mt-5">
                        <button type="submit" class="btn btn-success mx-5 px-4">
                            <i class="bi bi-floppy"></i> Guardar
                        </button>
                        <a href="listar.php" class="btn btn-secondary mx-5 px-4">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                    </div>

                </form>
            </div>

            <div class="col-md-4 d-flex justify-content-center align-items-center p-5">
                <img src="../assets/images/libroNuevo.png" class="img-fluid rounded" alt="Vista previa">
            </div>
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
