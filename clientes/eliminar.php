<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();

$id = $_GET['id'] ?? null;

if ($id) {
    $conn->query("DELETE FROM clientes WHERE id = $id");
}

header("Location: listar.php");
exit;
?>
