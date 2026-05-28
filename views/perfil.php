<?php
$cssExtra = 'perfil.css';
require_once __DIR__ . '/../partials/header.php';
?>

    <main class="container py-5">
        <section class="row g-4 align-items-stretch mb-4">
            <div class="col-lg-8">
                <div class="card hero-card h-100 border-0">
                    <div class="card-body p-4 p-md-5">
                        <span class="badge text-bg-light mb-3">
                            <i class="bi bi-stars me-1"></i>Perfil personal
                        </span>
                        <h1 class="display-5 fw-bold mb-3">Hola, soy Danny Romero</h1>
                        <p class="lead mb-4">
                            Estudiante de programacion con interes en crear soluciones web utiles,
                            ordenadas y faciles de usar.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-gold btn-lg" href="contacto.php">
                                <i class="bi bi-envelope-paper me-2"></i>Enviar mensaje
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card profile-card h-100 border-0 text-center">
                    <div class="card-body p-4 d-flex flex-column justify-content-center">
                        <img
                            class="profile-photo mx-auto mb-3"
                            src="../public/img/perfil.jpeg"
                            alt="Foto de perfil">
                        <h2 class="h4 mb-1">Danny Romero</h2>
                        <p class="text-secondary mb-2">
                            <i class="bi bi-geo-alt me-1"></i>Loja, Ecuador
                        </p>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <span class="badge rounded-pill text-bg-light">HTML5</span>
                            <span class="badge rounded-pill text-bg-light">CSS</span>
                            <span class="badge rounded-pill text-bg-light">JavaScript</span>
                            <span class="badge rounded-pill text-bg-light">PHP</span>
                            <span class="badge rounded-pill text-bg-light">MySQL</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="card clean-card border-0 mb-4">
            <div class="card-body p-4">
                <p class="section-label mb-2">
                    <i class="bi bi-journal-text me-1"></i>Sobre mi
                </p>
                <h3>Biografia corta</h3>
                <p class="mb-0 text-secondary">
                    Soy Danny Romero, una persona tranquila, curiosa y con ganas de seguir creciendo
                    en el mundo de la tecnologia. Me gusta aprender construyendo, probando ideas nuevas y
                    mejorando poco a poco en cada proyecto que desarrollo. Me gusta salir a correr por las mañanas
                    y esforzarme cada dia. Trato de aprender habilidades nuevas y mantenerme siempre distraido aprendiendo.
                </p>
            </div>
        </section>

        <section>
            <p class="section-label mb-2">
                <i class="bi bi-lightning-charge me-1"></i>Intereses
            </p>
            <h3 class="mb-3">Hobbies y habilidades</h3>
            <div class="row g-3">
                <div class="col-md-4">
                    <article class="card clean-card h-100 border-0">
                        <div class="card-body p-4">
                            <div class="icon-box mb-3"><i class="bi bi-music-note-beamed"></i></div>
                            <h3 class="h5">Musica</h3>
                            <p class="text-secondary mb-0">Disfruto escuchar musica para concentrarme, relajarme y encontrar nuevas ideas.</p>
                        </div>
                    </article>
                </div>

                <div class="col-md-4">
                    <article class="card clean-card h-100 border-0">
                        <div class="card-body p-4">
                            <div class="icon-box mb-3"><i class="bi bi-controller"></i></div>
                            <h3 class="h5">Videojuegos</h3>
                            <p class="text-secondary mb-0">Me gustan los videojuegos porque combinan estrategia, creatividad y entretenimiento.</p>
                        </div>
                    </article>
                </div>

                <div class="col-md-4">
                    <article class="card clean-card h-100 border-0">
                        <div class="card-body p-4">
                            <div class="icon-box mb-3"><i class="bi bi-camera"></i></div>
                            <h3 class="h5">Fotografia</h3>
                            <p class="text-secondary mb-0">Me interesa capturar momentos y detalles cotidianos desde una mirada creativa.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
