<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();

$active = "entradas";

$sql = "SELECT e.*, p.nombre 
        FROM entradas e
        JOIN productos p ON p.id = e.idProducto
        ORDER BY e.fecha DESC";

$res = $conn->query($sql);

include '../layouts/header.php';
include '../layouts/sidebar.php';

?>

<div class="main">
    <h2>📥 Entradas de inventario  
        <a href="crear.php" class="btn btn-primary btn-sm ms-2">Nueva</a>
    </h2>

    <div class="card-pro mt-3">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Fecha</th>
                </tr>
            </thead>

            <tbody>
            <?php if ($res->num_rows > 0): ?>
                <?php while($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['nombre'] ?></td>
                        <td><?= $row['cantidad'] ?></td>
                        <td><?= $row['fecha'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No hay entradas registradas</td></tr>
            <?php endif; ?>
            </tbody>

        </table>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>


