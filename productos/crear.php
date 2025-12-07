<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();

$active = "productos";
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre'];
    $tipo = $_POST['tipo'];
    $grosor = $_POST['grosor'];
    $alto = $_POST['alto'];
    $ancho = $_POST['ancho'];
    $precio = $_POST['precio'];

    if ($nombre === "" || $precio <= 0) {
        $mensaje = "Completa todos los campos obligatorios.";
    } else {
        $sql = "INSERT INTO productos (nombre, tipo, grosor, alto, ancho, precio) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdddd", $nombre, $tipo, $grosor, $alto, $ancho, $precio);

        if ($stmt->execute()) {
            $idProducto = $conn->insert_id;
            $conn->query("INSERT INTO inventario (idProducto, stockActual) VALUES ($idProducto, 0)");

            header("Location: listar.php");
            exit;
        } else {
            $mensaje = "Error al crear el producto.";
        }
    }
}

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="main">
    <h2>➕ Nuevo producto</h2>

    <div class="card-pro mt-3">

        <?php if ($mensaje): ?>
            <div class="alert alert-danger"><?= $mensaje ?></div>
        <?php endif; ?>

        <form method="POST">

            <label>Nombre *</label>
            <input type="text" name="nombre" class="form-control" required>

            <label>Tipo</label>
            <input type="text" name="tipo" class="form-control">

            <label>Grosor (mm)</label>
            <input type="number" step="0.01" name="grosor" class="form-control">

            <label>Alto (cm)</label>
            <input type="number" step="0.01" name="alto" class="form-control">

            <label>Ancho (cm)</label>
            <input type="number" step="0.01" name="ancho" class="form-control">

            <label>Precio *</label>
            <input type="number" step="0.01" name="precio" class="form-control" required>

            <button class="btn btn-primary mt-2">Guardar</button>

        </form>

    </div>
</div>

<?php include '../layouts/footer.php'; ?>


