<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();

$active = "clientes";
$id = $_GET['id'] ?? null;

if (!$id) { header("Location: listar.php"); exit; }

$res = $conn->query("SELECT * FROM clientes WHERE id=$id");
if ($res->num_rows === 0) {
    header("Location: listar.php");
    exit;
}

$cliente = $res->fetch_assoc();
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $tipoPago = $_POST['tipoPago'];
    $limite = $_POST['limiteCredito'];

    $sql = "UPDATE clientes SET nombre=?, telefono=?, direccion=?, tipoPago=?, limiteCredito=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssdi", $nombre, $telefono, $direccion, $tipoPago, $limite, $id);

    if ($stmt->execute()) {
        header("Location: listar.php");
        exit;
    } else {
        $mensaje = "Error al actualizar cliente.";
    }
}

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="main">

    <h2>✏️ Editar cliente</h2>

    <div class="card-pro mt-3">

        <?php if ($mensaje): ?><div class="alert alert-danger"><?= $mensaje ?></div><?php endif; ?>

        <form method="POST">

            <label>Nombre *</label>
            <input type="text" name="nombre" class="form-control" 
                   value="<?= $cliente['nombre'] ?>" required>

            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control"
                   value="<?= $cliente['telefono'] ?>">

            <label>Dirección</label>
            <input type="text" name="direccion" class="form-control"
                   value="<?= $cliente['direccion'] ?>">

            <label>Tipo de pago *</label>
            <select name="tipoPago" class="form-select" required>
                <option value="Contado" <?= $cliente['tipoPago']=='Contado'?'selected':'' ?>>Contado</option>
                <option value="Credito" <?= $cliente['tipoPago']=='Credito'?'selected':'' ?>>Crédito</option>
            </select>

            <label>Límite de crédito</label>
            <input type="number" step="0.01" name="limiteCredito" class="form-control"
                   value="<?= $cliente['limiteCredito'] ?>">

            <button class="btn btn-primary mt-2">Actualizar</button>

        </form>
    </div>

</div>

<?php include '../layouts/footer.php'; ?>
