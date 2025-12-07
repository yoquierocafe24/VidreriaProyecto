<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $conn->prepare("DELETE FROM empleados WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: listar.php");
exit;
?>
