<?php
require __DIR__ . '/../config/conexion.php';

echo "<pre>";
echo "Iniciando re-hasheo de contraseñas...\n\n";

// Traer usuarios
$sql = "SELECT id, usuario, contrasena FROM usuarios";
$res = $conn->query($sql);
$actualizados = 0;
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $id = $row['id'];
        $pass = $row['contrasena'];

        // Detectar si ya está hasheada (bcrypt típicamente empieza con $2y$ o $2a$ y tiene 60 caracteres)
        if (strlen($pass) >= 60 && (strpos($pass, '$2y$') === 0 || strpos($pass, '$2a$') === 0 || strpos($pass, '$argon2') === 0)) {
            echo "Usuario {$row['usuario']}: ya tiene hash, se salta.\n";
            continue;
        }

        // Generar hash y actualizar
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $sql2 = "UPDATE usuarios SET contrasena = ? WHERE id = ?";
        $stmt = $conn->prepare($sql2);
        $stmt->bind_param('si', $hash, $id);
        if ($stmt->execute()) {
            echo "Usuario {$row['usuario']}: actualizado a hash.\n";
            $actualizados++;
        } else {
            echo "Usuario {$row['usuario']}: error al actualizar -> " . $conn->error . "\n";
        }
    }
} else {
    echo "No hay usuarios.\n";
}

echo "\nRe-hasheo completado. Total actualizados: $actualizados\n";
echo "IMPORTANTE: borra o mueve este script por seguridad.\n";
echo "</pre>";
?>
