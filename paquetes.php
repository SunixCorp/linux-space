
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestores de paquetes — Linux Space</title>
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

    <main class="paquetes-page">

    <section class="content-section">

            <p class="section-label">UNIVERSO LINUX</p>

            <h2>Gestores de paquetes<span class="blue">.</span></h2>

            <p class="section-description">
                Herramientas que permiten instalar, actualizar y administrar
                programas en Linux.
            </p>

            
<div class="terminal-article">

    <!-- INTRODUCCIÓN -->
    <section class="article-section">
        <span class="article-number">01 / INTRODUCCIÓN</span>

        <h3>¿Qué es un gestor de paquetes?</h3>

        <p>
            Un gestor de paquetes es una herramienta que permite
            instalar, actualizar y eliminar programas en Linux.
            También administra las dependencias necesarias para
            que las aplicaciones funcionen correctamente.
        </p>

        <p>
            Gracias a estas herramientas, los usuarios pueden
            administrar el software de su sistema sin tener
            que realizar instalaciones manuales.
        </p>
    </section>

    <!-- FUNCIONAMIENTO -->
    <section class="article-section">
        <span class="article-number">02 / FUNCIONAMIENTO</span>

        <h3>¿Cómo funcionan?</h3>

        <p>
            Los gestores de paquetes utilizan repositorios:
            servidores donde se almacenan los programas y sus
            respectivas actualizaciones.
        </p>

        <div class="info-grid">

            <div class="info-card">
                <h4>Repositorios</h4>
                <p>
                    Almacenan los paquetes disponibles para
                    instalar en una distribución.
                </p>
            </div>

            <div class="info-card">
                <h4>Dependencias</h4>
                <p>
                    Permiten instalar los componentes que
                    necesita cada aplicación.
                </p>
            </div>

            <div class="info-card">
                <h4>Actualizaciones</h4>
                <p>
                    Facilitan mantener los programas
                    y componentes al día.
                </p>
            </div>

            <div class="info-card">
                <h4>Administración</h4>
                <p>
                    Permiten instalar, consultar y eliminar
                    paquetes del sistema.
                </p>
            </div>

        </div>
    </section>

    <!-- GESTORES -->
    <section class="article-section">
        <span class="article-number">03 / GESTORES</span>

        <h3>Los gestores más conocidos</h3>

        <p>
            Cada distribución Linux suele utilizar un gestor
            de paquetes predeterminado.
        </p>

        <div class="info-grid">

            <div class="info-card">
                <h3 class="paquete-pacman">Pacman</h3>
                <p>
                    Utilizado por Arch Linux y sus distribuciones
                    derivadas. Destaca por su rapidez y sencillez.
                </p>
            </div>

            <div class="info-card">
                <h3 class="paquete-apt">APT</h3>
                <p>
                    Utilizado en Debian, Ubuntu y distribuciones
                    derivadas. Ofrece una administración sencilla
                    del software.
                </p>
            </div>

            <div class="info-card">
                <h3 class="paquete-dnf">DNF</h3>
                <p>
                    Es el gestor de paquetes de Fedora.
                    Administra instalaciones, actualizaciones
                    y dependencias.
                </p>
            </div>

            <div class="info-card">
                <h3 class="paquete-zypper">Zypper</h3>
                <p>
                    Utilizado por openSUSE para administrar
                    paquetes y repositorios desde la terminal.
                </p>
            </div>

        </div>
    </section>

    <!-- COMPARACIÓN -->
    <section class="article-section">
        <span class="article-number">04 / COMPARACIÓN</span>

        <h3>¿Qué distribución utiliza cada uno?</h3>

        <div class="command-list">

            <div class="command-item">
                <code>Pacman</code>
                <span>Arch Linux y derivadas.</span>
            </div>

            <div class="command-item">
                <code>APT</code>
                <span>Debian, Ubuntu y derivadas.</span>
            </div>

            <div class="command-item">
                <code>DNF</code>
                <span>Fedora y sistemas relacionados.</span>
            </div>

            <div class="command-item">
                <code>Zypper</code>
                <span>openSUSE.</span>
            </div>

        </div>
    </section>

    <!-- COMANDOS -->
    <section class="article-section">
        <span class="article-number">05 / COMANDOS</span>

        <h3>Comandos básicos</h3>

        <p>
            Estos son algunos ejemplos de operaciones habituales
            realizadas mediante la terminal.
        </p>

        <h3 class="paquete-pacman">Pacman</h3>

        <div class="command-list">
            <div class="command-item">
                <code>sudo pacman -Syu</code>
                <span>Sincroniza y actualiza el sistema.</span>
            </div>
            <div class="command-item">
                <code>sudo pacman -S firefox</code>
                <span>Instala Firefox.</span>
            </div>
            <div class="command-item">
                <code>sudo pacman -R firefox</code>
                <span>Elimina Firefox.</span>
            </div>
        </div>

        <h3 class="paquete-apt">APT</h3>

        <div class="command-list">
            <div class="command-item">
                <code>sudo apt update</code>
                <span>Actualiza la lista de paquetes.</span>
            </div>
            <div class="command-item">
                <code>sudo apt upgrade</code>
                <span>Actualiza los programas instalados.</span>
            </div>
            <div class="command-item">
                <code>sudo apt install firefox</code>
                <span>Instala Firefox.</span>
            </div>
        </div>

        <h3 class="paquete-dnf">DNF</h3>

        <div class="command-list">
            <div class="command-item">
                <code>sudo dnf upgrade</code>
                <span>Actualiza los paquetes.</span>
            </div>
            <div class="command-item">
                <code>sudo dnf install firefox</code>
                <span>Instala Firefox.</span>
            </div>
            <div class="command-item">
                <code>sudo dnf remove firefox</code>
                <span>Elimina Firefox.</span>
            </div>
        </div>

        <h3 class="paquete-zypper">Zypper</h3>

        <div class="command-list">
            <div class="command-item">
                <code>sudo zypper refresh</code>
                <span>Actualiza los repositorios.</span>
            </div>
            <div class="command-item">
                <code>sudo zypper update</code>
                <span>Actualiza los paquetes.</span>
            </div>
            <div class="command-item">
                <code>sudo zypper install firefox</code>
                <span>Instala Firefox.</span>
            </div>
        </div>
    </section>

    <!-- CONCLUSIÓN -->
    <section class="article-section">
        <span class="article-number">06 / CONCLUSIÓN</span>

        <h3>¿Cuál deberías utilizar?</h3>

        <p>
            No necesitas elegir un gestor de paquetes por separado.
            Tu distribución Linux normalmente ya incluye uno
            configurado para trabajar con sus repositorios.
        </p>

        <p>
            Aprender sus comandos básicos te permitirá instalar
            programas, mantener tu sistema actualizado y administrar
            mejor tu entorno Linux.
        </p>
    </section>

    </div>

    </section>

</main>

    <script src="assets/js/script.js"></script>

</body>
</html>
