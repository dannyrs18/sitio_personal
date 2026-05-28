<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: login_admin.php');
    exit();
}

require_once __DIR__ . '/../config/db.php';

$sqlMensajes = "SELECT id, nombre, correo, mensaje, fecha_envio 
                FROM mensajes_contacto 
                ORDER BY fecha_envio DESC";
$resultado = $conexion->query($sqlMensajes);

$cssExtra = 'mensajes.css';
require_once __DIR__ . '/../partials/header.php';
?>

    <main class="container py-5">
        <div class="mb-4">
            <div>
                <p class="section-label mb-2">
                    <i class="bi bi-inbox me-1"></i>Zona privada
                </p>
                <h1 class="h2 mb-0">Mensajes de contacto</h1>
            </div>
        </div>

        <div class="card clean-card border-0">
            <div class="card-body p-0">
                <?php if ($resultado && $resultado->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Correo</th>
                                    <th>Mensaje</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($mensaje = $resultado->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($mensaje['id']); ?></td>
                                        <td><?php echo htmlspecialchars($mensaje['nombre']); ?></td>
                                        <td>
                                            <a href="mailto:<?php echo htmlspecialchars($mensaje['correo']); ?>">
                                                <?php echo htmlspecialchars($mensaje['correo']); ?>
                                            </a>
                                        </td>
                                        <td><?php echo nl2br(htmlspecialchars($mensaje['mensaje'])); ?></td>
                                        <td><?php echo htmlspecialchars($mensaje['fecha_envio']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="p-4 text-center text-secondary">
                        <i class="bi bi-inbox display-5 d-block mb-2"></i>
                        Todavia no hay mensajes registrados.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
<?php
$conexion->close();
?>
