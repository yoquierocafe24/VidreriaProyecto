<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();
$active = "clientes";

$sql = "SELECT * FROM clientes ORDER BY nombre";
$res = $conn->query($sql);

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="main">

    <h2>👥 Clientes
        <a href="crear.php" class="btn btn-primary btn-sm ms-2">Nuevo cliente</a>
    </h2>

    <div class="card-pro mt-3">
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Tipo de pago</th>
                    <th>Límite crédito</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
            <?php if ($res->num_rows > 0): ?>
                <?php while($c = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $c['nombre'] ?></td>
                        <td><?= $c['telefono'] ?></td>
                        <td><?= $c['direccion'] ?></td>

                        <td>
                            <?php if ($c['tipoPago'] == 'Contado'): ?>
                                <span class="badge bg-success">Contado</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Crédito</span>
                            <?php endif; ?>
                        </td>

                        <td>$<?= number_format($c['limiteCredito'], 2) ?></td>

                        <td>
                            <a href="editar.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                            <a href="eliminar.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('¿Eliminar cliente?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No hay clientes registrados.</td></tr>
            <?php endif; ?>
            </tbody>

        </table>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>
