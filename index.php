<?php
session_start();

require_once 'config/database.php';
require_once 'roles/administrador/Administrador.php';
require_once 'roles/bibliotecario/Bibliotecario.php';
require_once 'roles/usuario/UsuarioNormal.php';

$db = (new Database())->connect();
$error = '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clases = [
        'administrador' => Administrador::class,
        'bibliotecario' => Bibliotecario::class,
        'usuario' => UsuarioNormal::class
    ];

    foreach ($clases as $rol => $clase) {
        $obj = new $clase($db);

        if ($obj->autenticar($email, $password)) {
            $_SESSION['usuario'] = [
                'id' => $obj->getId(),
                'nombre' => $obj->getNombre(),
                'email' => $obj->getEmail(),
                'rol' => $rol
            ];

            header("Location: /TP1_PP_GUILLEN_LLUBISAY/roles/$rol/dashboard.php");
            exit;
        }
    }

    $error = " Credenciales inválidas. Inténtalo nuevamente.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login | Biblioteca Escolar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="styles/styles-login.css">
</head>
<body class="login-page">

<div class="login-container">
    <div class="login-card">

        <img src="assets/images/usr.png" alt="Usr Biblioteca" class="login-img">

        <h2>Iniciar sesión</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email" name="email" id="email" class="form-control" required
                       value="<?= htmlspecialchars($email) ?>" autocomplete="off">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" name="password" id="password" class="form-control" required autocomplete="off">
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">Ingresar</button>
            </div>

        <div class="text-center ms-3 mt-4 text-muted small">
            <i class="bi bi-info-circle me-1"></i>
            ¿No tienes una cuenta? <span class="fw-semibold">Contacta con el administrador</span>
        </div>
        </form>

        <p class="text-center mt-3 text-muted">Biblioteca Escolar - Sistema de Gestión</p>
    </div>
</div>

</body>
</html>
