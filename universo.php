
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>El universo Linux — Linux Space</title>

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
            <a href="distros.php">/distros</a>
            <a href="filosofia.php">/filosofia</a>
            <a href="universo.php" class="active">/universo</a>
            <a href="about.php">/acerca-de</a>
        </nav>

        <div class="system-status">
            <span class="status-dot"></span>
            SISTEMA ACTIVO
        </div>

    </header>

    <main>

        <section id="universo" class="content-section">

            <p class="section-label">UNIVERSO </p>

            <h2>El universo Linux<span class="blue">.</span></h2>

            <p class="section-description">
                Conoce los conceptos que forman parte del ecosistema Linux.
            </p>

            
<div class="concept-grid">

    
<article class="concept-card">
    <span class="concept-number">01</span>

    <h3>La terminal</h3>

    <p>
        Interactúa con tu sistema, ejecuta comandos
        y administra archivos.
    </p>

    <a href="terminal.php">
        Explorar concepto →
    </a>
</article>


    <article class="concept-card">
        <span class="concept-number">02</span>
        <h3>Entornos de escritorio</h3>
        <p>
            Personaliza la experiencia visual con KDE Plasma,
            GNOME y otros.
        </p>
        <a href="entornos.php">
            Explorar concepto →
        </a>
    </article>

    <article class="concept-card">
        <span class="concept-number">03</span>
        <h3>Gestores de paquetes</h3>
        <p>
            Instala y administra aplicaciones mediante
            herramientas especializadas.
        </p>
        <a href="paquetes.php">
            Explorar concepto →
        </a>
    </article>

</div>


        </section>

    </main>

    <script src="assets/js/script.js"></script>

</body>
</html>
