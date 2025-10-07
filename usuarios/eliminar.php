<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'administrador') {
    header("Location: ../index.php");
    exit;
}

require_once '../config/database.php';
require_once '../roles/administrador/Administrador.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php?msg=error");
    exit;
}

$id = (int) $_GET['id'];

$db = (new Database())->connect();
$administrador = new Administrador($db);
$administrador->setId($id);

if ($administrador->delete()) {
    header("Location: listar.php?msg=ok");
    exit;
} else {
    header("Location: listar.php?msg=error");
    exit;
}
