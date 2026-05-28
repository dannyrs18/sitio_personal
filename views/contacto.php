<?php
session_start();

$errores = $_SESSION['errores'] ?? [];
$datos = $_SESSION['datos'] ?? [];
$exito = $_SESSION['exito'] ?? '';

unset($_SESSION['errores'], $_SESSION['datos'], $_SESSION['exito']);
$cssExtra = 'contacto.css';
require_once __DIR__ . '/../partials/header.php';
?>

    <main class="container pt-5">
        <div class="row g-4 align-items-start">
            <section class="col-lg-5">
                <div class="card hero-card border-0">
                    <div class="card-body p-4 p-md-5">
                        <span class="badge text-bg-light mb-3">
                            <i class="bi bi-chat-dots me-1"></i>Contacto
                        </span>
                        <h1 class="h2 fw-bold mb-3">Enviame un mensaje</h1>
                        <p class="mb-4">
                            Completa el formulario y tu mensaje quedara guardado en la base de datos.
                            Esta pagina usa validacion en HTML5 y validacion adicional en PHP.
                        </p>
                        <div class="contact-detail">
                            <i class="bi bi-database-check"></i>
                            <span>Registro seguro</span>
                        </div>
                        <div class="contact-detail">
                            <i class="bi bi-check2-circle"></i>
                            <span>Validacion</span>
                        </div>
                        <div class="contact-detail">
                            <i class="bi bi-shield-check"></i>
                            <span>Proteccion CAPTCHA</span>
                        </div>
                        <div class="contact-detail">
                            <i class="bi bi-hourglass-split"></i>
                            <span>Limite de 3 mensajes cada 24 horas</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="col-lg-7">
                <div class="card clean-card border-0">
                    <div class="card-body p-4 p-md-5">
                        <?php if ($exito): ?>
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($exito); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($errores)): ?>
                            <div class="alert alert-danger">
                                <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Revisa los campos:</strong>
                                <ul class="mb-0 mt-2">
                                    <?php foreach ($errores as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form id="form-contacto" action="../actions/procesar_contacto.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label" for="nombre">
                                    <i class="bi bi-person me-1"></i>Nombre
                                </label>
                                <input
                                    class="form-control form-control-lg"
                                    id="nombre"
                                    name="nombre"
                                    type="text"
                                    maxlength="100"
                                    value="<?php echo htmlspecialchars($datos['nombre'] ?? ''); ?>"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="correo">
                                    <i class="bi bi-envelope me-1"></i>Correo electronico
                                </label>
                                <input
                                    class="form-control form-control-lg"
                                    id="correo"
                                    name="correo"
                                    type="email"
                                    maxlength="120"
                                    value="<?php echo htmlspecialchars($datos['correo'] ?? ''); ?>"
                                    required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="mensaje">
                                    <i class="bi bi-pencil-square me-1"></i>Mensaje
                                </label>
                                <textarea
                                    class="form-control form-control-lg"
                                    id="mensaje"
                                    name="mensaje"
                                    rows="5"
                                    minlength="10"
                                    maxlength="1000"
                                    required><?php echo htmlspecialchars($datos['mensaje'] ?? ''); ?></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="captcha">
                                    <i class="bi bi-shield-lock me-1"></i>Codigo de seguridad
                                </label>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <img
                                        id="imagen-captcha"
                                        class="captcha-img"
                                        src="../actions/captcha.php"
                                        alt="Codigo de seguridad">
                                    <button class="btn btn-outline-secondary" type="button" id="btn-recargar-captcha">
                                        <i class="bi bi-arrow-clockwise me-1"></i>Cambiar
                                    </button>
                                </div>
                                <input
                                    class="form-control form-control-lg"
                                    id="captcha"
                                    name="captcha"
                                    type="text"
                                    maxlength="5"
                                    placeholder="Escribe el codigo de la imagen"
                                    required>
                            </div>

                            <button id="btn-enviar" class="btn btn-gold btn-lg w-100" type="submit">
                                <i id="icono-boton" class="bi bi-send me-2"></i><span id="texto-boton">Enviar mensaje</span>
                            </button>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script src="../public/js/contacto.js"></script>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
