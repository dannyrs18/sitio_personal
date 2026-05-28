<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/contacto.php');
    exit();
}

$nombre = trim($_POST['nombre'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');
$captcha = strtoupper(trim($_POST['captcha'] ?? ''));
$errores = [];

if ($nombre === '') {
    $errores[] = 'El nombre es obligatorio.';
}

if ($correo === '') {
    $errores[] = 'El correo es obligatorio.';
} elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errores[] = 'El correo no tiene un formato valido.';
} elseif (strlen($correo) > 100) {
    $errores[] = 'El correo no debe superar 100 caracteres.';
}

if ($mensaje === '') {
    $errores[] = 'El mensaje es obligatorio.';
}

if ($captcha === '') {
    $errores[] = 'El codigo de seguridad es obligatorio.';
} elseif (!isset($_SESSION['captcha']) || $captcha !== $_SESSION['captcha']) {
    $errores[] = 'El codigo de seguridad no coincide.';
}

if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    $_SESSION['datos'] = [
        'nombre' => $nombre,
        'correo' => $correo,
        'mensaje' => $mensaje,
    ];
    header('Location: ../views/contacto.php');
    exit();
}

require_once __DIR__ . '/../config/db.php';

$nombreSql = $conexion->real_escape_string($nombre);
$correoSql = $conexion->real_escape_string($correo);
$mensajeSql = $conexion->real_escape_string($mensaje);

$limiteMensajes = 3;
$sqlCantidadCorreosEnviados = "SELECT COUNT(*) AS total 
                               FROM mensajes_contacto 
                               WHERE correo = '$correoSql' 
                               AND fecha_envio >= DATE_SUB(NOW(), INTERVAL 1 DAY)";

$resultadoLimite = $conexion->query($sqlCantidadCorreosEnviados);
$totalMensajes = $resultadoLimite->fetch_assoc()['total'] ?? 0;

if ($totalMensajes >= $limiteMensajes) {
    $_SESSION['errores'] = ['Ya se alcanzo el limite de 3 mensajes para este correo en las ultimas 24 horas.'];
    $_SESSION['datos'] = compact('nombre', 'correo', 'mensaje');
    header('Location: ../views/contacto.php');
    exit();
}

$sqlInsertarMensaje = "INSERT INTO mensajes_contacto (nombre, correo, mensaje) 
                       VALUES ('$nombreSql', '$correoSql', '$mensajeSql')";

if ($conexion->query($sqlInsertarMensaje)) {
    unset($_SESSION['captcha']);
    $_SESSION['exito'] = 'Tu mensaje fue enviado correctamente.';
} else {
    $_SESSION['errores'] = ['No se pudo guardar el mensaje. Intenta nuevamente.'];
    $_SESSION['datos'] = compact('nombre', 'correo', 'mensaje');
}

$conexion->close();

header('Location: ../views/contacto.php');
exit();
