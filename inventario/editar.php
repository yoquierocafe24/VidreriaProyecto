<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: ver.php'); exit; }

// obtener inventario (por producto)
$sql = "SELECT i.*, p.nombre FROM inventario i JOIN productos p ON p.id = i.idProducto WHERE i.idProducto = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc() ?: null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stock = intval($_POST['stock']);
    $minimo = intval($_POST['minimo']);
    if ($row) {
        $sql = "UPDATE inventario SET stockActual=?, stockMinimo=? WHERE idProducto=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('iii', $stock, $minimo, $id);
        $stmt->execute();
    } else {
        $sql = "INSERT INTO inventario (idProducto, stockActual, stockMinimo) VALUES (?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('iii', $id, $stock, $minimo);
        $stmt->execute();
    }
    header('Location: ver.php'); exit;
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Editar Inventario</title><link rel="stylesheet" href="../css/styles.css"></head>
<body>
<div class="sidebar"><h1>Vidriería</h1><nav><a href="../dashboard.php">Inicio</a><a href="ver.php">Inventario</a></nav></div>
<div class="main">
    <h2>Editar Inventario - <?= htmlspecialchars($row['nombre'] ?? 'Producto') ?></h2>
    <form method="post">
        <input name="stock" value="<?= htmlspecialchars($row['stockActual'] ?? 0) ?>" placeholder="Stock actual">
        <input name="minimo" value="<?= htmlspecialchars($row['stockMinimo'] ?? 5) ?>" placeholder="Stock mínimo">
        <button type="submit">Guardar</button>
    </form>
</div>
</body>
</html>
