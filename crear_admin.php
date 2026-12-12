
<?php

require_once "config/conexion.php";

$nombre = "Administrador";
$usuario = "admin";
$correo = "admin@aldairautomotores.com";
$password = "Aldair2026*";

try {

    $consulta = $conexion->prepare(
        "SELECT id FROM usuarios
         WHERE usuario = ? OR correo = ?"
    );

    $consulta->execute([$usuario, $correo]);

    if ($consulta->fetch()) {

        die("El usuario administrador ya existe.");

    }

    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    $sql = "INSERT INTO usuarios
            (nombre, usuario, correo, password, rol)
            VALUES (?, ?, ?, ?, 'administrador')";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        $nombre,
        $usuario,
        $correo,
        $passwordHash
    ]);

    echo "Administrador creado correctamente.";

} catch (PDOException $e) {

    error_log($e->getMessage());

    echo "No fue posible crear el administrador.";

}
