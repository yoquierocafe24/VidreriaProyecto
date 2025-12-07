<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();
$active = "empleados";

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $puesto = $_POST['puesto'];
    $salario = $_POST['salario'];

    $sql = "INSERT INTO empleados (nombre, telefono, correo, puesto, salario)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssd", $nombre, $telefono, $correo, $puesto, $salario);

    if ($stmt->execute()) {
        header("Location: listar.php");
        exit;
    } else {
        $mensaje = "Error al registrar el empleado.";
    }
}

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="main">
    <h2>➕ Nuevo empleado</h2>

    <div class="card-pro mt-3">
        <?php if ($mensaje): ?><div class="alert alert-danger"><?= $mensaje ?></div><?php endif; ?>

        <form method="POST">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" required>

            <label>Puesto</label>
            <input type="text" name="puesto" class="form-control" required>

            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control">

            <label>Correo</label>
            <input type="email" name="correo" class="form-control">

            <label>Salario (Lps)</label>
            <input type="number" name="salario" class="form-control" step="0.01">

            <button class="btn btn-success mt-2">Guardar</button>
        </form>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>
