
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Distribuciones Linux — Linux Space</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="grid-background"></div>

    <header class="navbar">

        <a href="index.php" class="logo">
            <img
                src="https://cdn.simpleicons.org/archlinux/1793D1"
                class="logo-icon"
                alt=""
            >
            <span>sunix</span>@linux
            <span class="version-tag">Beta 0.3</span>
        </a>

        <button class="menu-toggle" id="menu-toggle" aria-label="Abrir menú">
            ☰
        </button>

        <nav id="main-nav">
            <a href="index.php">/inicio</a>
            <a href="distros.php" class="active">/distros</a>
            <a href="filosofia.php">/filosofia</a>
            <a href="universo.php">/universo</a>
            <a href="about.php">/acerca-de</a>
        </nav>

        <div class="system-status">
            <span class="status-dot"></span>
            SISTEMA ACTIVO
        </div>

    </header>

    <main>

        <section id="distros" class="content-section distros-section">

            <p class="section-label">SISTEMA </p>

            <h2>Distribuciones Linux<span class="blue">.</span></h2>

            <p class="section-description">
                Explora diferentes distribuciones y encuentra tu sistema ideal.
            </p>

           

    <div class="distro-grid">

    <!-- ARCH LINUX -->
    <article class="distro-card">
        <div class="distro-logo">
            <img src="https://cdn.simpleicons.org/archlinux/1793D1"
                 alt="Logotipo de Arch Linux">
        </div>

        <h3>Arch Linux</h3>

        <p>
            Una distribución independiente que ofrece un sistema
            ligero, flexible y altamente personalizable. Su filosofía
            se basa en mantener las cosas simples.
        </p>

        <span class="distro-tag">Rolling Release</span>

        <div class="distro-info">
            <p><strong>Origen:</strong> Canadá</p>
            <p><strong>Gestor:</strong> Pacman</p>
            <p><strong>Escritorio:</strong> Ninguno predeterminado</p>
            <p><strong>Dificultad:</strong> Avanzada</p>
        </div>

        <a href="https://archlinux.org/"
           target="_blank" class="distro-link">
            Conocer distribución →
        </a>
    </article>


    <!-- UBUNTU -->
    <article class="distro-card">
        <div class="distro-logo">
            <img src="https://cdn.simpleicons.org/ubuntu/E95420"
                 alt="Logotipo de Ubuntu">
        </div>

        <h3>Ubuntu</h3>

        <p>
            Una distribución basada en Debian que destaca por su
            facilidad de uso, estabilidad y gran comunidad.
            Es una opción popular para computadoras y servidores.
        </p>

        <span class="distro-tag">Basada en Debian</span>

        <div class="distro-info">
            <p><strong>Origen:</strong> Isla de Man</p>
            <p><strong>Gestor:</strong> APT</p>
            <p><strong>Escritorio:</strong> GNOME</p>
            <p><strong>Dificultad:</strong> Principiante</p>
        </div>

        <a href="https://ubuntu.com/"
           target="_blank" class="distro-link">
            Conocer distribución →
        </a>
    </article>


    <!-- FEDORA -->
    <article class="distro-card">
        <div class="distro-logo">
            <img src="https://cdn.simpleicons.org/fedora/51A2DA"
                 alt="Logotipo de Fedora">
        </div>

        <h3>Fedora</h3>

        <p>
            Una distribución comunitaria que apuesta por el software
            libre y las tecnologías modernas. Es conocida por
            incorporar novedades del ecosistema Linux.
        </p>

        <span class="distro-tag">Impulsada por la comunidad</span>

        <div class="distro-info">
            <p><strong>Origen:</strong> Estados Unidos</p>
            <p><strong>Gestor:</strong> DNF</p>
            <p><strong>Escritorio:</strong> GNOME</p>
            <p><strong>Dificultad:</strong> Intermedia</p>
        </div>

        <a href="https://fedoraproject.org/es/"
           target="_blank" class="distro-link">
            Conocer distribución →
        </a>
    </article>

</div>


        


        </section>

    </main>

    <script src="assets/js/script.js"></script>

</body>
</html>
