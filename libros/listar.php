<?php
session_start();

if (!isset($_SESSION['usuario']) || !in_array($_SESSION['usuario']['rol'], ['administrador', 'bibliotecario'])) {
    header("Location: ../index.php");
    exit;
}

require_once '../config/database.php';
require_once '../clases/Libro.php';

$db = (new Database())->connect();
$libroObj = new Libro($db);
$libros = $libroObj->getAll()->fetchAll();

// aqui obtengo el rol de la sesión para el dashboard

$rol = $_SESSION['usuario']['rol'];
$dashboardUrl = ($rol === 'administrador') 
    ? '../roles/administrador/dashboard.php' 
    : '../roles/bibliotecario/dashboard.php';
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Listado de Libros</title>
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

<div class="container mt-5 d-flex">
    <a href="agregar.php" class="btn btn-success mb-3">
        <i class="bi bi-plus-circle"></i> Agregar libro
    </a>

    <a href="<?= $dashboardUrl ?>" class="btn btn-primary mb-3 ms-auto">
        <i class="bi bi-arrow-return-left"></i> Volver al Dashboard
    </a>
</div>

<div  class="container mt-5 bg-franja">
<h1 class= "fs-2 fw-bold" >Libros registrados</h1>
</div>

<div class="container mt-5">


<?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] === 'ok'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Operación realizada correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php elseif ($_GET['msg'] === 'error'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            Ocurrió un error.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>
<?php endif; ?>


<table class="table table-bordered border-dark table-striped table-hover align-middle">
    <thead class="table-primary text-center bg-franja primary">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Autor</th>
            <th>Año</th>
            <th>Ejemplares</th>
            <th>Imagen</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($libros as $libro): ?>
            <tr>
                <td class="text-center"><?= htmlspecialchars($libro['id']) ?></td>
                <td><?= htmlspecialchars($libro['titulo']) ?></td>
                <td><?= htmlspecialchars($libro['autor']) ?></td>
                <td class="text-center"><?= htmlspecialchars($libro['anio_publicacion']) ?></td>
                <td class="text-center"><?= htmlspecialchars($libro['nro_ejemplar']) ?></td>
                <td class="text-center">
                    <?php
                    $rutaImg = '../assets/images/' . $libro['imagen'];
                    if (!empty($libro['imagen']) && file_exists($rutaImg)):
                        $rutaImgUrl = '../assets/images/' . rawurlencode($libro['imagen']);
                    ?>
                        <img src="<?= $rutaImgUrl ?>" alt="Imagen del libro" 
                             class="img-thumbnail"
                             style="width: 80px; height: 100px; object-fit: cover;">
                    <?php else: ?>
                        <span class="text-muted">No hay imagen</span>
                    <?php endif; ?>
                </td>
                <td class="text-center">
                    <a href="editar.php?id=<?= $libro['id'] ?>" 
                       class="btn btn-sm btn-outline-primary me-2" 
                       title="Editar">
                        <i class="bi bi-pencil-square"></i>
                    </a>

                    <button type="button" class="btn btn-sm btn-outline-danger" 
                            data-bs-toggle="modal" data-bs-target="#confirmEliminar<?= $libro['id'] ?>"
                            title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>

                    <div class="modal fade" id="confirmEliminar<?= $libro['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-danger text-white">
                                    <h4 class="modal-title w-100 text-center">Confirmar eliminación</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                </div>
                                <div class="modal-body">
                                    ¿Está seguro que desea eliminar el libro <strong><?= htmlspecialchars($libro['titulo']) ?></strong>?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    <a href="eliminar.php?id=<?= $libro['id'] ?>" class="btn btn-danger">Eliminar</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="mt-3 alert alert-primary">
     <i class="bi bi-book"></i><strong> Total de libros registrados:</strong> <?= count($libros) ?>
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
