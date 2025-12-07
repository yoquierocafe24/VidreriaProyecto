<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();

$active = "inventario";

$sql = "SELECT 
            p.id, p.nombre, p.tipo, p.grosor, p.alto, p.ancho, p.precio,
            COALESCE(i.stockActual,0) AS stockActual,
            COALESCE(i.stockMinimo,5) AS stockMinimo
        FROM productos p
        LEFT JOIN inventario i ON i.idProducto = p.id";

$res = $conn->query($sql);

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="main">
    <h2>📦 Inventario</h2>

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
                    <th>Mínimo</th>
                    <th>Acciones</th>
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
                        <td><?= $row['stockMinimo'] ?></td>

                        <td>
                            <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                            <a href="../entradas/crear.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Entrada</a>
                            <a href="../salidas/crear.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Salida</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="9">No hay productos en inventario</td></tr>
            <?php endif; ?>
            </tbody>

        </table>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>


