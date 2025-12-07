<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();
$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $sql = "DELETE FROM productos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: listar.php');
exit;
?>
