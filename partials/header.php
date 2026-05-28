<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sitio personal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../public/css/style.css">
    <?php if (isset($cssExtra)): ?>
        <link rel="stylesheet" href="../public/css/<?php echo $cssExtra; ?>">
    <?php endif; ?>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand container navbar-dark">
            <a class="navbar-brand fw-bold" href="../index.php">
                <i class="bi bi-person-circle me-2"></i>Mi Sitio Personal
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="../index.php">Inicio</a>
                <a class="nav-link" href="contacto.php">Contacto</a>

                <?php if (isset($_SESSION['admin'])): ?>
                    <a class="nav-link" href="mensajes.php">Mensajes</a>
                    <a class="btn btn-outline-danger btn-sm ms-md-2 d-flex align-items-center gap-2" href="../actions/logout_admin.php">
                        <i class="bi bi-box-arrow-right"></i>Cerrar sesion
                    </a>
                <?php else: ?>
                    <a class="nav-link" href="login_admin.php">Privado</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
