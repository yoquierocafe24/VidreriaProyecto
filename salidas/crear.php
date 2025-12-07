<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();
$active = "salidas";

// Obtener el producto si viene desde inventario
$idProducto = $_GET['id'] ?? null;

// Lista de productos
$productos = $conn->query("SELECT * FROM productos ORDER BY nombre");
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idProducto = intval($_POST['idProducto']);
    $cantidad = intval($_POST['cantidad']);

    if ($cantidad <= 0) {
        $mensaje = "Cantidad inválida.";
    } else {

        // Consultar stock actual
        $stockQuery = $conn->prepare("SELECT stockActual FROM inventario WHERE idProducto = ?");
        $stockQuery->bind_param("i", $idProducto);
        $stockQuery->execute();
        $stockResult = $stockQuery->get_result();

        if ($stockResult->num_rows === 0) {
            $mensaje = "El producto no está en inventario.";
        } else {
            $stock = $stockResult->fetch_assoc()['stockActual'];

            if ($stock < $cantidad) {
                $mensaje = "No hay suficiente stock. Disponible: $stock";
            } else {

                // Registrar salida
                $sql = "INSERT INTO salidas (idProducto, cantidad) VALUES (?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ii", $idProducto, $cantidad);

                if ($stmt->execute()) {

                    // Restar del inventario de forma segura
                    $update = $conn->prepare("
                        UPDATE inventario 
                        SET stockActual = stockActual - ? 
                        WHERE idProducto = ?
                    ");
                    $update->bind_param("ii", $cantidad, $idProducto);
                    $update->execute();

                    header("Location: listar.php");
                    exit;
                } else {
                    $mensaje = "Error al registrar la salida.";
                }
            }
        }
    }
}

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="main">
    <h2>📤 Registrar salida</h2>

    <div class="card-pro mt-3">
        <?php if ($mensaje): ?>
            <div class="alert alert-danger"><?= $mensaje ?></div>
        <?php endif; ?>

        <form method="POST">

            <label>Producto</label>
            <select class="form-select" name="idProducto" required>
                <?php while($p = $productos->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>" <?= ($p['id'] == $idProducto ? "selected" : "") ?>>
                        <?= $p['nombre'] ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Cantidad</label>
            <input type="number" name="cantidad" class="form-control" required>

            <button class="btn btn-danger mt-2">Guardar</button>
        </form>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>



