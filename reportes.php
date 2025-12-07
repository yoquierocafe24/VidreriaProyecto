<?php
require 'config/conexion.php';
require 'helpers/auth.php';
check_auth();
$active = "reportes";

include 'layouts/header.php';
include 'layouts/sidebar.php';

// Total inventario
$valorInventario = $conn->query("
    SELECT SUM(p.precio * COALESCE(i.stockActual,0)) AS total
    FROM productos p
    LEFT JOIN inventario i ON p.id = i.idProducto
")->fetch_assoc()['total'] ?? 0;

// Productos bajo stock mínimo
$bajoStock = $conn->query("
    SELECT p.nombre, i.stockActual, i.stockMinimo
    FROM inventario i
    JOIN productos p ON p.id = i.idProducto
    WHERE i.stockActual < i.stockMinimo
");

?>

<div class="main">
    <h2>📊 Reportes</h2>

    <div class="row g-3 mt-2">

        <div class="col-md-4">
            <div class="metric-card text-center">
                <i class="ri-file-chart-fill metric-icon"></i>
                <h6>Valor total del inventario</h6>
                <h3>Lps.<?= number_format($valorInventario, 2) ?></h3>
            </div>
        </div>

    </div>

    <div class="card-pro mt-4">
        <h4>⚠️ Productos con bajo stock</h4>

        <table class="table mt-3">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Stock actual</th>
                    <th>Stock mínimo</th>
                </tr>
            </thead>

            <tbody>
            <?php if ($bajoStock->num_rows > 0): ?>
                <?php while($row = $bajoStock->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['nombre'] ?></td>
                        <td><?= $row['stockActual'] ?></td>
                        <td><?= $row['stockMinimo'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="3">Todo está en orden ✔️</td></tr>
            <?php endif; ?>
            </tbody>

        </table>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>


