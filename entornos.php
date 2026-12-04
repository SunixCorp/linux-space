
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entornos de escritorio — Linux Space</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/png" href="/favicon.png?v=2">
</head>
<body>

    <div class="grid-background"></div>

    <header class="navbar">
        <a href="index.php" class="logo">
            <img src="https://cdn.simpleicons.org/archlinux/1793D1"
                 class="logo-icon" alt="">
            <span>sunix</span>@linux
            <span class="version-tag">Beta 0.3</span>
        </a>

        <button class="menu-toggle" id="menu-toggle" aria-label="Abrir menú">☰</button>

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

    <main class="entornos-page">

    <section class="content-section">

            <p class="section-label">UNIVERSO LINUX</p>

            <h2>Entornos de escritorio<span class="blue">.</span></h2>

            <p class="section-description">
                La interfaz gráfica que conecta al usuario con su sistema Linux.
            </p>

            
<div class="terminal-article">

    <!-- INTRODUCCIÓN -->
    <section class="article-section">
        <span class="article-number">01 / INTRODUCCIÓN</span>

        <h3>¿Qué es un entorno de escritorio?</h3>

        <p>
            Un entorno de escritorio es el conjunto de elementos
            gráficos que permiten interactuar con un sistema Linux.
            Incluye ventanas, paneles, menús, iconos y herramientas
            para administrar el equipo.
        </p>

        <p>
            Cada entorno ofrece una experiencia diferente,
            tanto en apariencia como en funcionamiento y consumo
            de recursos.
        </p>
    </section>

    <!-- COMPONENTES -->
    <section class="article-section">
        <span class="article-number">02 / COMPONENTES</span>

        <h3>¿Cómo está compuesto?</h3>

        <p>
            Un entorno de escritorio combina diferentes elementos
            que trabajan juntos para ofrecer una experiencia gráfica.
        </p>

        <div class="info-grid">

            <div class="info-card">
                <h4>Administrador de ventanas</h4>
                <p>Controla el tamaño, posición y comportamiento de las ventanas.</p>
            </div>

            <div class="info-card">
                <h4>Paneles</h4>
                <p>Permiten acceder a aplicaciones, notificaciones y herramientas.</p>
            </div>

            <div class="info-card">
                <h4>Gestor de archivos</h4>
                <p>Facilita la navegación y administración de archivos y carpetas.</p>
            </div>

            <div class="info-card">
                <h4>Menús y aplicaciones</h4>
                <p>Organizan los programas y facilitan el acceso a sus funciones.</p>
            </div>

        </div>
    </section>

    <!-- ENTORNOS -->
    <section class="article-section">
        <span class="article-number">03 / ENTORNOS</span>

        <h3>Los entornos más conocidos</h3>

        <p>
            Linux cuenta con una gran variedad de entornos
            de escritorio. Estos son algunos de los más utilizados.
        </p>

        <div class="info-grid">

            <div class="info-card">
                <h3 class="entorno-kde">KDE Plasma</h3>
                <p>
                    Un entorno moderno, elegante y altamente personalizable.
                    Permite modificar prácticamente todos los aspectos
                    de su apariencia y funcionamiento.
                </p>
            </div>

            <div class="info-card">
                <h3 class="entorno-gnome">GNOME</h3>
                <p>
                    Destaca por su diseño minimalista y una experiencia
                    sencilla. Su interfaz está pensada para mantener
                    un espacio de trabajo limpio y organizado.
                </p>
            </div>

            <div class="info-card">
                <h3 class="entorno-xfce">XFCE</h3>
                <p>
                    Un entorno ligero, rápido y estable. Es una buena
                    alternativa para equipos con recursos limitados.
                </p>
            </div>

            <div class="info-card">
                <h3 class="entorno-cinnamon">Cinnamon</h3>
                <p>
                    Ofrece una experiencia tradicional, con menú de
                    aplicaciones, panel y ventanas. Su diseño resulta
                    familiar para muchos usuarios.
                </p>
            </div>

            <div class="info-card">
                <h3 class="entorno-lxqt">LXQt</h3>
                <p>
                    Un entorno ligero que busca consumir pocos recursos
                    sin renunciar a una interfaz gráfica funcional.
                </p>
            </div>

        </div>
    </section>

    <!-- COMPARACIÓN -->
    <section class="article-section">
        <span class="article-number">04 / COMPARACIÓN</span>

        <h3>Consumo de recursos</h3>

        <p>
            El consumo depende de la distribución, configuración,
            aplicaciones y equipo utilizado. De forma general,
            podemos comparar sus características así:
        </p>

        <div class="command-list">

            <div class="command-item">
                <code>KDE Plasma</code>
                <span>Consumo variable y personalización amplia.</span>
            </div>

            <div class="command-item">
                <code>GNOME</code>
                <span>Experiencia completa y mayor demanda relativa.</span>
            </div>

            <div class="command-item">
                <code>XFCE</code>
                <span>Ligero y adecuado para equipos modestos.</span>
            </div>

            <div class="command-item">
                <code>Cinnamon</code>
                <span>Equilibrio entre apariencia y rendimiento.</span>
            </div>

            <div class="command-item">
                <code>LXQt</code>
                <span>Diseñado para consumir pocos recursos.</span>
            </div>

        </div>
    </section>

    <!-- CONCLUSIÓN -->
    <section class="article-section">
        <span class="article-number">05 / CONCLUSIÓN</span>

        <h3>¿Cuál deberías elegir?</h3>

        <p>
            No existe un entorno perfecto para todos. Si buscas
            personalización, KDE Plasma es una excelente alternativa.
            Si prefieres simplicidad, puedes considerar GNOME.
        </p>

        <p>
            Para equipos modestos, XFCE y LXQt son opciones interesantes.
            Cinnamon, por su parte, ofrece una experiencia tradicional
            y familiar.
        </p>

        <p>
            La mejor elección depende de tus preferencias y de los
            recursos disponibles en tu equipo.
        </p>
        
        </div>

    </section>

</main>

    <script src="assets/js/script.js"></script>

</body>
</html>
