<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();
$active = "empleados";

$empleados = $conn->query("SELECT * FROM empleados ORDER BY nombre");

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="main">
    <h2>👥 Empleados
        <a href="crear.php" class="btn btn-primary btn-sm ms-2">Nuevo</a>
    </h2>

    <div class="card-pro mt-3">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Puesto</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Salario</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($e = $empleados->fetch_assoc()): ?>
                <tr>
                    <td><?= $e['id'] ?></td>
                    <td><?= $e['nombre'] ?></td>
                    <td><?= $e['puesto'] ?></td>
                    <td><?= $e['telefono'] ?></td>
                    <td><?= $e['correo'] ?></td>
                    <td>Lps. <?= number_format($e['salario'],2) ?></td>
                    <td>
                        <a href="editar.php?id=<?= $e['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="eliminar.php?id=<?= $e['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('¿Eliminar empleado?')">Eliminar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>
