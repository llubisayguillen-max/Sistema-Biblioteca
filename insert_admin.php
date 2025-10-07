<?php
require_once 'config/database.php';

$db = (new Database())->connect();

$nombre = "Katerin";
$email = "katyAdmin@ejemplo.com";
$passwordPlano = "123"; 
$rol = "administrador";

$passwordHash = password_hash($passwordPlano, PASSWORD_DEFAULT);

$query = "INSERT INTO usuarios (nombre, email, password, rol) VALUES (:nombre, :email, :password, :rol)";
$stmt = $db->prepare($query);

$stmt->bindParam(':nombre', $nombre);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':password', $passwordHash);
$stmt->bindParam(':rol', $rol);

if ($stmt->execute()) {
    echo "Usuario admin insertado correctamente.<br>";
    echo "Email: $email<br>";
    echo "Password: $passwordPlano<br>";
} else {
    echo "Error al insertar el usuario.";
}
?>
