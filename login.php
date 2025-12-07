<?php
require 'config/conexion.php';
session_start();

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $pass = $_POST['contrasena'] ?? '';

    if ($usuario === '' || $pass === '') {
        $mensaje = 'Completa todos los campos.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $data = $stmt->get_result();

        if ($data->num_rows === 1) {
            $user = $data->fetch_assoc();

            if (password_verify($pass, $user["contrasena"])) {
                $_SESSION["usuario_id"] = $user["id"];
                $_SESSION["usuario"] = $user["usuario"];
                header("Location: dashboard.php");
                exit;
            }
        }

        $mensaje = "Usuario o contraseña incorrectos.";
    }
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Login</title>

    <!-- Bootstrap + estilos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/pa.css">
</head>

<body>

<div class="centered">
    <div class="card-login">

        <h2 class="mb-3">
            <i class="ri-lock-2-fill"></i> Iniciar sesión
        </h2>

        <?php if ($mensaje): ?>
            <div class="alert alert-danger p-2"><?= $mensaje ?></div>
        <?php endif; ?>

        <form method="POST">

            <input type="text" name="usuario" class="form-control" placeholder="Usuario" required>

            <input type="password" name="contrasena" class="form-control" placeholder="Contraseña" required>

            <button class="btn btn-primary mt-2 w-100">Entrar</button>
            

            <p class="small-muted">¿No tienes cuenta? <a href="register.php">Regístrate</a></p>

        </form>

    </div>
</div>

<footer class="py-3 text-center small text-muted">
    © <?= date('Y') ?> Vidrios George — Sistema ERP
</footer>

</body>
</html>






require 'layouts/header.php';
?>
<div class="main" style="max-width:520px;margin:5rem auto;">
  <div class="card">
    <h2 class="mb-3">🔒 Iniciar sesión</h2>
    <?php if($mensaje): ?><div class="alert"><?=htmlspecialchars($mensaje)?></div><?php endif; ?>
    <form method="post" action="">
      <input type="text" name="usuario" placeholder="Usuario" required>
      <br>
      <input type="password" name="contrasena" placeholder="Contraseña" required>
      br
      <button class="btn btn-primary mt-2" type="submit">Entrar</button>
    </form>
    <p class="small-muted">¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
  </div>
</div>
<?php require 'layouts/footer.php'; ?>