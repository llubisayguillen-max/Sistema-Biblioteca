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

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit;
}

$id = (int) $_GET['id'];
$usuarioData = $administrador->getById($id);

if (!$usuarioData) {
    echo "Usuario no encontrado";
    exit;
}

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $administrador->setId($id);
    $administrador->setNombre($_POST['nombre']);
    $administrador->setEmail($_POST['email']);
    $administrador->setRol($_POST['rol']);
    
    //solo se actualiza la pass si ingresa un valor
    if (!empty($_POST['password'])) {
        $administrador->setPassword($_POST['password']);

        $query = "UPDATE usuarios SET nombre=:nombre, email=:email, rol=:rol, password=:password WHERE id=:id";
        $stmt = $db->prepare($query);
        $hashed = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt->bindParam(':nombre', $_POST['nombre']);
        $stmt->bindParam(':email', $_POST['email']);
        $stmt->bindParam(':rol', $_POST['rol']);
        $stmt->bindParam(':password', $hashed);
        $stmt->bindParam(':id', $id);
        if ($stmt->execute()) {
            header("Location: listar.php");
            exit;
        } else {
            $mensaje = "Error al actualizar usuario.";
        }
    } else {
        if ($administrador->update()) {
            header("Location: listar.php");
            exit;
        } else {
            $mensaje = "Error al actualizar usuario.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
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
<h2 class= "fs-2 fw-bold" >Editar usuario</h2>
</div>

    <?php if ($mensaje): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>


<div class="container mt-5">
    <div class="card shadow w-85 mx-auto">
        <div class="row g-0 align-items-center">

            <div class="col-12 p-4">
                <form method="POST" action="" class="row g-4">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label fw-bold">Nombre *</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" required value="<?= htmlspecialchars($usuarioData['nombre']) ?>" />
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-bold">Correo electrónico *</label>
                        <input type="email" name="email" id="email" class="form-control" required value="<?= htmlspecialchars($usuarioData['email']) ?>" />
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label fw-bold">Contraseña <small class="text-danger">(dejar vacío para no cambiar)</small></label>
                        <input type="password" name="password" id="password" class="form-control" />
                    </div>

                    <div class="col-md-6">
                        <label for="rol" class="form-label fw-bold">Rol *</label>
                        <select name="rol" id="rol" class="form-select" required>
                            <option value="administrador" <?= $usuarioData['rol'] === 'administrador' ? 'selected' : '' ?>>Administrador</option>
                            <option value="bibliotecario" <?= $usuarioData['rol'] === 'bibliotecario' ? 'selected' : '' ?>>Bibliotecario</option>
                            <option value="usuario" <?= $usuarioData['rol'] === 'usuario' ? 'selected' : '' ?>>Usuario</option>
                        </select>
                    </div>

                    <div class="col-12 d-flex justify-content-center mt-5">
                        <button type="submit" class="btn btn-success mx-5 px-4">
                            <i class="bi bi-floppy"></i> Actualizar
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


<footer class="footer text-white py-3 mt-5">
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
