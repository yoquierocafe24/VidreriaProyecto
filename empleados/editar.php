<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();
$active = "empleados";

$id = $_GET['id'] ?? null;

if (!$id) die("ID inválido");

$result = $conn->prepare("SELECT * FROM empleados WHERE id = ?");
$result->bind_param("i", $id);
$result->execute();
$emp = $result->get_result()->fetch_assoc();

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $puesto = $_POST['puesto'];
    $salario = $_POST['salario'];

    $update = $conn->prepare("
        UPDATE empleados
        SET nombre=?, telefono=?, correo=?, puesto=?, salario=?
        WHERE id=?
    ");
    $update->bind_param("ssssdi", $nombre, $telefono, $correo, $puesto, $salario, $id);

    if ($update->execute()) {
        header("Location: listar.php");
        exit;
    } else {
        $mensaje = "Error al actualizar empleado.";
    }
}

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="main">
    <h2>✏️ Editar empleado</h2>

    <div class="card-pro mt-3">
        <?php if ($mensaje): ?><div class="alert alert-danger"><?= $mensaje ?></div><?php endif; ?>

        <form method="POST">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= $emp['nombre'] ?>" required>

            <label>Puesto</label>
            <input type="text" name="puesto" class="form-control" value="<?= $emp['puesto'] ?>" required>

            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?= $emp['telefono'] ?>">

            <label>Correo</label>
            <input type="email" name="correo" class="form-control" value="<?= $emp['correo'] ?>">

            <label>Salario</label>
            <input type="number" name="salario" class="form-control"
                   step="0.01" value="<?= $emp['salario'] ?>">

            <button class="btn btn-warning mt-2">Actualizar</button>
        </form>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>
