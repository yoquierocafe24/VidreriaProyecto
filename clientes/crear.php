<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();
$active = "clientes";

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $tipoPago = $_POST['tipoPago'];
    $limite = $_POST['limiteCredito'];

    if ($nombre === "") {
        $mensaje = "El nombre del cliente es obligatorio.";
    } else {
        $sql = "INSERT INTO clientes (nombre, telefono, direccion, tipoPago, limiteCredito) 
                VALUES (?, ?, ?, ?, ?)";
                
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssd", $nombre, $telefono, $direccion, $tipoPago, $limite);

        if ($stmt->execute()) {
            header("Location: listar.php");
            exit;
        } else {
            $mensaje = "Error al registrar cliente.";
        }
    }
}

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="main">
    <h2>➕ Agregar cliente</h2>

    <div class="card-pro mt-3">

        <?php if ($mensaje): ?><div class="alert alert-danger"><?= $mensaje ?></div><?php endif; ?>

        <form method="POST">

            <label>Nombre *</label>
            <input type="text" name="nombre" class="form-control" required>

            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control">

            <label>Dirección</label>
            <input type="text" name="direccion" class="form-control">

            <label>Tipo de pago *</label>
            <select name="tipoPago" class="form-select" required>
                <option value="Contado">Contado</option>
                <option value="Credito">Crédito</option>
            </select>

            <label>Límite de crédito (si aplica)</label>
            <input type="number" step="0.01" name="limiteCredito" class="form-control" value="0">

            <button class="btn btn-primary mt-2">Guardar</button>

        </form>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>
