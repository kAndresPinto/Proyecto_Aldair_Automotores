<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/conexion.php";

// ==========================================
// VALIDAR SESIÓN
// ==========================================

if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../../index.php");
    exit;
}

// ==========================================
// PROTEGER SALIDA HTML
// ==========================================

function e($valor) {
    return htmlspecialchars(
        (string)($valor ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

// ==========================================
// TOKEN CSRF
// ==========================================

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

function verificarToken() {

    $token = $_POST["csrf_token"] ?? "";

    if (
        empty($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $token)
    ) {
        http_response_code(403);
        exit("Solicitud no válida.");
    }
}

// ==========================================
// MENSAJES
// ==========================================

function mensaje($tipo, $texto) {

    $_SESSION["mensaje"] = [
        "tipo" => $tipo,
        "texto" => $texto
    ];

}

function mostrarMensaje() {

    if (!isset($_SESSION["mensaje"])) {
        return;
    }

    $m = $_SESSION["mensaje"];

    $clases = [
        "success" => "alert-success",
        "danger" => "alert-danger",
        "warning" => "alert-warning"
    ];

    $clase = $clases[$m["tipo"]] ?? "alert-info";

    echo '<div class="alert ' . $clase . ' alert-dismissible fade show">';

    echo e($m["texto"]);

    echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';

    echo '</div>';

    unset($_SESSION["mensaje"]);

}

// ==========================================
// SUBIR FOTOGRAFÍA (CORREGIDO PARA GUARDAR EN /img/)
// ==========================================

function subirFotografia($archivo) {

    if (
        !isset($archivo) ||
        $archivo["error"] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if ($archivo["error"] !== UPLOAD_ERR_OK) {
        throw new Exception("Error al cargar la fotografía.");
    }

    // Máximo 5 MB
    if ($archivo["size"] > 5 * 1024 * 1024) {
        throw new Exception("La fotografía supera el límite de 5 MB.");
    }

    // Verificar que sea una imagen real
    $info = @getimagesize($archivo["tmp_name"]);

    if ($info === false) {
        throw new Exception("El archivo no es una imagen válida.");
    }

    $mime = $info["mime"];

    $formatos = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    if (!isset($formatos[$mime])) {
        throw new Exception("Solo se permiten imágenes JPG, PNG o WEBP.");
    }

    // Crear nombre aleatorio
    $extension = $formatos[$mime];
    $nombreArchivo = bin2hex(random_bytes(20)) . "." . $extension;

    // ⚠️ AQUÍ ESTÁ EL CAMBIO: Guardamos en la carpeta 'img' de la raíz
    $directorio = __DIR__ . "/../../img/";

    if (!is_dir($directorio)) {
        // Intentar crear la carpeta con permisos correctos
        if (!mkdir($directorio, 0755, true)) {
            throw new Exception("No se pudo crear la carpeta de fotografías. Verifica los permisos de la carpeta img.");
        }
    }

    $destino = $directorio . $nombreArchivo;

    if (!move_uploaded_file($archivo["tmp_name"], $destino)) {
        throw new Exception("No fue posible guardar la fotografía. Verifica permisos de escritura.");
    }

    // Retornamos la ruta relativa para guardar en la base de datos
    return "img/" . $nombreArchivo; 
}

// ==========================================
// ELIMINAR ARCHIVO FÍSICO
// ==========================================

function eliminarArchivoFotografia($ruta) {

    // Ajustamos la ruta base a 'img'
    $base = realpath(__DIR__ . "/../../img");

    if (!$base || !$ruta) {
        return;
    }

    $nombre = basename($ruta);
    $archivo = $base . DIRECTORY_SEPARATOR . $nombre;

    if (is_file($archivo)) {
        unlink($archivo);
    }

}

// ==========================================
// REDIRECCIÓN
// ==========================================

function volverListado() {
    header("Location: index.php");
    exit;
}