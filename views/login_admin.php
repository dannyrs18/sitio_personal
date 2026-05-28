<?php
session_start();

if (isset($_SESSION['admin'])) {
    header('Location: mensajes.php');
    exit();
}

$error = $_GET['error'] ?? '';

require_once __DIR__ . '/../partials/header.php';
?>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card clean-card border-0">
                    <div class="card-body p-4 p-md-5">
                        <p class="section-label mb-2">
                            <i class="bi bi-shield-lock me-1"></i>Zona privada
                        </p>
                        <h1 class="h3 mb-4">Acceso de administrador</h1>

                        <?php if ($error === 'datos'): ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>Usuario o contrasena incorrectos.
                            </div>
                        <?php endif; ?>

                        <form action="../actions/procesar_admin.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label" for="usuario">
                                    <i class="bi bi-person me-1"></i>Usuario
                                </label>
                                <input class="form-control form-control-lg" type="text" id="usuario" name="usuario" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="password">
                                    <i class="bi bi-key me-1"></i>Contrasena
                                </label>
                                <input class="form-control form-control-lg" type="password" id="password" name="password" required>
                            </div>

                            <button class="btn btn-gold btn-lg w-100" type="submit">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
