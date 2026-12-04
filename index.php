

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Linux Space — Software Libre</title>

    <link rel="icon" type="image/png" href="/favicon.png">

    <link rel="stylesheet" href="assets/css/style.css">


  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
</script>

</head>

<body>

    <div class="grid-background"></div>

    <header class="navbar">

        <a href="#inicio" class="logo">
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
    <a href="#inicio">/inicio</a>
    <a href="distros.php">/distros</a>
    <a href="filosofia.php">/filosofia</a>
    <a href="universo.php">/universo</a>
    <a href="about.php">/acerca-de</a>
</nav>
        <div class="system-status">
    <span class="status-dot"></span>
    SISTEMA ACTIVO
</div>

    </header>

    <main id="inicio">

        <section class="hero">

            <div class="hero-content">

                <p class="eyebrow">BIENVENIDO A LINUX SPACE</p>

                <h1>
                    Explora el mundo<br>
                    <span>del software libre.</span>
                </h1>

                <p class="description">
                    Un espacio dedicado a Linux, la tecnología,
                    el software libre y la libertad de personalizar.
                </p>

                <div class="hero-buttons">

                <a href="distros.php" class="primary-button">
                   Explorar sistema →
                </a>

    <a href="about.php" class="secondary-button">
        Sobre el proyecto
    </a>

</div>

            </div>

            
<div class="terminal">

<div class="terminal">

    <div class="terminal-top">

        <div class="terminal-dots">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <span class="terminal-title">usuario@linux: ~</span>

        <span class="terminal-menu">•••</span>

    </div>

    <div class="terminal-content" id="terminal-content">

        <div id="terminal-history">

            <p class="terminal-info">
                Linux Space Terminal [Versión 0.1]
            </p>

            <p class="terminal-info">
                Escribe <span class="blue">ayuda</span> para ver los comandos disponibles.
            </p>

        </div>

        <form id="terminal-form" class="terminal-line">

            <span class="prompt">usuario@linux</span>
            <span class="symbol">:</span>
            <span class="directory">~</span>
            <span class="symbol">$</span>

            <input
                type="text"
                id="terminal-input"
                autocomplete="off"
                spellcheck="false"
                autofocus
            >

        </form>

    </div>

</div>


</div>


            </div>

        </section>

        

        

</section>

    <script src="assets/js/script.js?v=4" defer></script>


</body>
</html>
