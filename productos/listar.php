<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();

$active = "productos";

$sql = "SELECT p.*, COALESCE(i.stockActual,0) AS stockActual
        FROM productos p
        LEFT JOIN inventario i ON i.idProducto = p.id";
$res = $conn->query($sql);

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="main">
    <h2>📦 Productos
        <a href="crear.php" class="btn btn-primary btn-sm ms-2">Nuevo</a>
    </h2>

    <div class="card-pro mt-3">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Grosor</th>
                    <th>Dimensiones</th>
                    <th>Precio</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>

            <?php if ($res->num_rows > 0): ?>
                <?php while($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['nombre'] ?></td>
                        <td><?= $row['tipo'] ?></td>
                        <td><?= $row['grosor'] ?> mm</td>
                        <td><?= $row['alto'] ?> x <?= $row['ancho'] ?></td>
                        <td>$<?= number_format($row['precio'], 2) ?></td>
                        <td><?= $row['stockActual'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">No hay productos registrados</td></tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>


