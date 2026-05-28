<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'sitio_personal';

$conexion = new mysqli($host, $user, $pass, $db);

if ($conexion->connect_error) {
    die('Error de conexion: ' . $conexion->connect_error);
}

