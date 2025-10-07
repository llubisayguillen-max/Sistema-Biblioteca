<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'administrador') {
    header("Location: ../index.php");
    exit;
}

require_once '../config/database.php';
require_once '../roles/administrador/Administrador.php';

$db = (new Database())->connect();
$administrador = new Administrador($db);

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $administrador->setNombre($_POST['nombre']);
    $administrador->setEmail($_POST['email']);
    $administrador->setPassword($_POST['password']);
    $administrador->setRol($_POST['rol']);

    if ($administrador->create()) {
        header("Location: listar.php");
        exit;
    } else {
        $mensaje = "Error al crear el usuario.";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Crear Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../styles/styles-dashboard.css">
</head>
<body>

<div class="container-fluid bg-franja mb-4">
    <div class="d-flex justify-content-between align-items-center px-4">
        <h1 class= "fs-1 fw-bold">BIBLIOTECA ESCOLAR</h1>
        <a href="../../logout.php" class="btn btn-danger">Cerrar sesión</a>
    </div>
</div>

<div  class="container mt-5 bg-franja">
<h2 class= "fs-2 fw-bold" >Crear nuevo usuario</h2>
</div>


    <?php if ($mensaje): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>


<div class="container mt-5">
    <div class="card shadow w-85 mx-auto">
        <div class="row g-0">

            <div class="col-12 d-flex justify-content-center align-items-center p-4">
                <img src="../assets/images/usr.png" class="img-fluid" alt="Imagen usuario" style="max-height: 150px;">
            </div>

            <div class="col-12 p-4">
                <form method="POST" action="" class="row g-4">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label fw-bold">Nombre *</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-bold">Correo electrónico *</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label fw-bold">Contraseña *</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="rol" class="form-label fw-bold">Rol *</label>
                        <select name="rol" id="rol" class="form-select" required>
                            <option value="administrador">Administrador</option>
                            <option value="bibliotecario">Bibliotecario</option>
                            <option value="usuario">Usuario</option>
                        </select>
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
