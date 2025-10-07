<?php
session_start();
if (!isset($_SESSION['usuario']) || !in_array($_SESSION['usuario']['rol'], ['administrador', 'bibliotecario'])) {
    header("Location: ../index.php");
    exit;
}

require_once '../config/database.php';
require_once '../clases/Libro.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit;
}

$db = (new Database())->connect();
$libro = new Libro($db);
$libro->id = $_GET['id'];
$libro->delete();

header("Location: listar.php");
exit;
