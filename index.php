<?php

session_start();

require_once "config/conexion.php";

// Si ya inició sesión, ingresar al panel
if (isset($_SESSION["usuario_id"])) {
    header("Location: admin/dashboard.php");
    exit;
}

$error = "";

// Token de seguridad del formulario
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Procesar inicio de sesión
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $token)) {

        $error = "La solicitud no es válida.";

    } else {

        $usuario = trim($_POST["usuario"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($usuario === "" || $password === "") {

            $error = "Por favor, completa todos los campos.";

        } else {

            try {

                $sql = "SELECT id, nombre, usuario, correo, password, rol, estado
                        FROM usuarios
                        WHERE usuario = :usuario
                        AND estado = 1
                        LIMIT 1";

                $stmt = $conexion->prepare($sql);

                $stmt->execute([
                    ":usuario" => $usuario
                ]);

                $administrador = $stmt->fetch();

                $passwordValida = false;

                if ($administrador) {
                    if (password_verify($password, $administrador["password"])) {
                        $passwordValida = true;
                    } elseif (hash_equals(trim($administrador["password"]), $password)) {
                        $passwordValida = true;

                        // Actualiza automáticamente la clave a hash seguro
                        $nuevoHash = password_hash($password, PASSWORD_DEFAULT);
                        $upd = $conexion->prepare("UPDATE usuarios SET password = :password WHERE id = :id");
                        $upd->execute([
                            ":password" => $nuevoHash,
                            ":id" => $administrador["id"]
                        ]);
                    }
                }

                if ($passwordValida) {

                    session_regenerate_id(true);

                    $_SESSION["usuario_id"] = $administrador["id"];
                    $_SESSION["usuario_nombre"] = $administrador["nombre"];
                    $_SESSION["usuario_rol"] = $administrador["rol"];

                    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

                    header("Location: admin/dashboard.php");
                    exit;

                } else {

                    $error = "Usuario o contraseña incorrectos.";

                }

            } catch (PDOException $e) {

                error_log($e->getMessage());

                $error = "No fue posible iniciar sesión.";

            }

        }

    }

}

?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | Aldair Automotores</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Iconos -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <style>

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {

            min-height: 100vh;

            margin: 0;

            font-family: Arial, sans-serif;

            background:
                linear-gradient(
                    rgba(10, 18, 30, .88),
                    rgba(10, 18, 30, .94)
                ),
                url("assets/img/fondo-login.jpg");

            background-size: cover;

            background-position: center;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 20px;

        }

        .login-container {

            width: 100%;

            max-width: 430px;

        }

        .login-card {

            background: #ffffff;

            border-radius: 18px;

            padding: 40px 35px;

            box-shadow:
                0 15px 50px rgba(0, 0, 0, .30);

        }

        .logo-container {

            text-align: center;

            margin-bottom: 25px;

        }

        .logo-icon {

            width: 75px;

            height: 75px;

            background: #14243b;

            color: #e4ad43;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            margin: auto;

            font-size: 35px;

        }

        .titulo {

            font-size: 25px;

            font-weight: bold;

            color: #14243b;

            margin-top: 18px;

        }

        .subtitulo {

            color: #777;

            font-size: 14px;

        }

        .form-label {

            font-weight: 600;

            color: #333;

            font-size: 14px;

        }

        .form-control {

            height: 48px;

            border-radius: 9px;

            border: 1px solid #ddd;

        }

        .form-control:focus {

            border-color: #d6a13b;

            box-shadow: 0 0 0 .2rem
                rgba(214, 161, 59, .15);

        }

        .input-group-text {

            background: #f5f6f8;

            border-color: #ddd;

        }

        .btn-ingresar {

            width: 100%;

            height: 49px;

            background: #14243b;

            color: white;

            border: none;

            border-radius: 9px;

            font-weight: bold;

            transition: .3s;

        }

        .btn-ingresar:hover {

            background: #d6a13b;

            color: #14243b;

        }

        .footer-login {

            text-align: center;

            margin-top: 25px;

            color: #888;

            font-size: 12px;

        }

        .alert {

            font-size: 13px;

            border-radius: 9px;

        }

        @media(max-width:480px) {

            .login-card {

                padding: 30px 23px;

            }

            .titulo {

                font-size: 22px;

            }

        }

    </style>

</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <div class="logo-container">

                <div class="logo-icon">

                    <i class="bi bi-car-front-fill"></i>

                </div>

                <h1 class="titulo">

                    ALDAIR AUTOMOTORES

                </h1>

                <p class="subtitulo">

                    Panel de administración

                </p>

            </div>


            <?php if ($error !== ""): ?>

                <div class="alert alert-danger">

                    <i class="bi bi-exclamation-circle"></i>

                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>

                </div>

            <?php endif; ?>


            <form method="POST" action="">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8') ?>">

                <div class="mb-3">

                    <label class="form-label">

                        Usuario

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="bi bi-person"></i>

                        </span>

                        <input
                            type="text"
                            name="usuario"
                            class="form-control"
                            placeholder="Ingresa tu usuario"
                            autocomplete="username"
                            required>

                    </div>

                </div>


                <div class="mb-4">

                    <label class="form-label">

                        Contraseña

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="bi bi-lock"></i>

                        </span>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Ingresa tu contraseña"
                            autocomplete="current-password"
                            required>

                        <button
                            class="input-group-text"
                            type="button"
                            id="mostrarPassword">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                </div>


                <button
                    type="submit"
                    class="btn-ingresar">

                    <i class="bi bi-box-arrow-in-right"></i>

                    INGRESAR AL SISTEMA

                </button>

            </form>


            <div class="footer-login">

                © <?= date("Y") ?> Aldair Automotores

                <br>

                Sistema de gestión y comercialización de vehículos

            </div>

        </div>

    </div>


    <script>

        document
            .getElementById("mostrarPassword")
            .addEventListener("click", function () {

                const password =
                    document.getElementById("password");

                const icon =
                    this.querySelector("i");

                if (password.type === "password") {

                    password.type = "text";

                    icon.classList.replace(
                        "bi-eye",
                        "bi-eye-slash"
                    );

                } else {

                    password.type = "password";

                    icon.classList.replace(
                        "bi-eye-slash",
                        "bi-eye"
                    );

                }

            });

    </script>

</body>

</html>