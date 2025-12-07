<?php
require 'config/conexion.php';
require 'helpers/auth.php';
check_auth();

$active = "dashboard";

// métricas principales
$totalProductos = $conn->query("SELECT COUNT(*) AS t FROM productos")->fetch_assoc()['t'];
$totalStock = $conn->query("SELECT SUM(stockActual) AS s FROM inventario")->fetch_assoc()['s'] ?? 0;
$valorInventario = $conn->query("SELECT SUM(p.precio * COALESCE(i.stockActual,0)) AS v FROM productos p LEFT JOIN inventario i ON i.idProducto=p.id")->fetch_assoc()['v'] ?? 0;

// nuevas métricas
$totalEmpleados = $conn->query("SELECT COUNT(*) AS t FROM empleados")->fetch_assoc()['t'];
$totalClientes = $conn->query("SELECT COUNT(*) AS t FROM clientes")->fetch_assoc()['t'];

include 'layouts/header.php';
include 'layouts/sidebar.php';
?>

<div class="main">
    <h2 class="mb-3"> Panel principal</h2>

    <!-- Tarjetas principales -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="metric-card text-center">
                <div class="metric-icon ri-box-3-fill"></div>
                <h6>Productos</h6>
                <h3><?= $totalProductos ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="metric-card text-center">
                <div class="metric-icon ri-stack-fill"></div>
                <h6>Stock total</h6>
                <h3><?= $totalStock ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="metric-card text-center">
                <div class="metric-icon ri-money-dollar-circle-fill"></div>
                <h6>Valor inventario</h6>
                <h3>Lps.<?= number_format($valorInventario, 2) ?></h3>
            </div>
        </div>
    </div>

    <!-- Nuevas tarjetas -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="metric-card text-center">
                <div class="metric-icon ri-group-fill"></div>
                <h6>Empleados</h6>
                <h3><?= $totalEmpleados ?></h3>
            </div>
        </div>

        <div class="col-md-6">
            <div class="metric-card text-center">
                <div class="metric-icon ri-user-3-fill"></div>
                <h6>Clientes</h6>
                <h3><?= $totalClientes ?></h3>
            </div>
        </div>
    </div>

    <!-- Movimientos -->
    <div class="card-pro">
        <h4>Últimos movimientos</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $movs = $conn->query("
                SELECT 'Entrada' AS tipo, e.cantidad, p.nombre, e.fecha
                FROM entradas e
                JOIN productos p ON p.id = e.idProducto
                UNION ALL
                SELECT 'Salida', s.cantidad, p.nombre, s.fecha
                FROM salidas s
                JOIN productos p ON p.id = s.idProducto
                ORDER BY fecha DESC
                LIMIT 10
            ");

            if ($movs->num_rows > 0):
                while ($m = $movs->fetch_assoc()):
            ?>
                <tr>
                    <td><?= $m['tipo'] ?></td>
                    <td><?= $m['nombre'] ?></td>
                    <td><?= $m['cantidad'] ?></td>
                    <td><?= $m['fecha'] ?></td>
                </tr>
            <?php endwhile; else: ?>
                <tr><td colspan="4">No hay movimientos recientes</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>




