<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/login_admin.php');
    exit();
}

$usuario = trim($_POST['usuario'] ?? '');
$password = $_POST['password'] ?? '';

if ($usuario === 'admin' && $password === 'admin123') {
    $_SESSION['admin'] = true;
    header('Location: ../views/mensajes.php');
    exit();
}

header('Location: ../views/login_admin.php?error=datos');
exit();
