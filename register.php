<?php
require 'config/conexion.php';
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

    if ($nombre === '' || $usuario === '' || $contrasena === '') {
        $mensaje = 'Completa todos los campos.';
    } else {
        $sql = "SELECT id FROM usuarios WHERE usuario = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $usuario);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $mensaje = 'El nombre de usuario ya existe.';
        } else {
            $hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (nombre, usuario, contrasena) VALUES (?,?,?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('sss', $nombre, $usuario, $hash);
            if ($stmt->execute()) {
                $mensaje = 'Usuario creado. Ya puedes iniciar sesión.';
            } else {
                $mensaje = 'Error al crear usuario.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Registro - Vidriería</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body class="centered">
<div class="card">
    <h2>Registro de usuario</h2>
    <?php if($mensaje): ?><div class="alert"><?=htmlspecialchars($mensaje)?></div><?php endif; ?>
    <form method="post" action="">
        <input type="text" name="nombre" placeholder="Nombre completo" required>
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="contrasena" placeholder="Contraseña" required>
        <button type="submit">Crear cuenta</button>
    </form>
    <p>¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p>
</div>
</body>
</html>
