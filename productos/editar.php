<?php
require '../config/conexion.php';
require '../helpers/auth.php';
check_auth();

$active = "productos";

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: listar.php");
    exit;
}

$sql = "SELECT * FROM productos WHERE id = $id LIMIT 1";
$res = $conn->query($sql);

if ($res->num_rows === 0) {
    header("Location: listar.php");
    exit;
}

$producto = $res->fetch_assoc();
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre'];
    $tipo = $_POST['tipo'];
    $grosor = $_POST['grosor'];
    $alto = $_POST['alto'];
    $ancho = $_POST['ancho'];
    $precio = $_POST['precio'];

    if ($nombre === "" || $precio <= 0) {
        $mensaje = "Todos los campos obligatorios deben ser completados.";
    } else {
        $sql = "UPDATE productos SET nombre=?, tipo=?, grosor=?, alto=?, ancho=?, precio=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssddddi", $nombre, $tipo, $grosor, $alto, $ancho, $precio, $id);

        if ($stmt->execute()) {
            header("Location: listar.php");
            exit;
        } else {
            $mensaje = "Error al actualizar.";
        }
    }
}

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="main">
    <h2>✏️ Editar producto</h2>

    <div class="card-pro mt-3">

        <?php if ($mensaje): ?>
            <div class="alert alert-danger"><?= $mensaje ?></div>
        <?php endif; ?>

        <form method="POST">

            <label>Nombre *</label>
            <input type="text" name="nombre" class="form-control"
                   value="<?= $producto['nombre'] ?>" required>

            <label>Tipo</label>
            <input type="text" name="tipo" class="form-control"
                   value="<?= $producto['tipo'] ?>">

            <label>Grosor (mm)</label>
            <input type="number" step="0.01" name="grosor" class="form-control"
                   value="<?= $producto['grosor'] ?>">

            <label>Alto (cm)</label>
            <input type="number" step="0.01" name="alto" class="form-control"
                   value="<?= $producto['alto'] ?>">

            <label>Ancho (cm)</label>
            <input type="number" step="0.01" name="ancho" class="form-control"
                   value="<?= $producto['ancho'] ?>">

            <label>Precio *</label>
            <input type="number" step="0.01" name="precio" class="form-control"
                   value="<?= $producto['precio'] ?>" required>

            <button class="btn btn-primary mt-2">Actualizar</button>

        </form>

    </div>
</div>

<?php include '../layouts/footer.php'; ?>

