
const form = document.getElementById("terminal-form");
const input = document.getElementById("terminal-input");
const history = document.getElementById("terminal-history");
const terminal = document.getElementById("terminal-content");

// Comandos disponibles

const themes = {
    arch: {
        accent: "#1793d1",
        green: "#3fb950"
    },
    matrix: {
        accent: "#00ff66",
        green: "#00cc55"
    },
    red: {
        accent: "#ff4d4d",
        green: "#ff8585"
    },
    purple: {
        accent: "#b48eff",
        green: "#d2a8ff"
    }
};

function changeTheme(name) {
    const theme = themes[name];

    if (!theme) {
        showOutput("Tema no encontrado. Usa: theme arch, matrix, red o purple", true);
        return;
    }

    document.documentElement.style.setProperty("--accent", theme.accent);
    document.documentElement.style.setProperty("--green", theme.green);

    showOutput("Tema cambiado a: " + name);
}


const commands = {
    ayuda: () => `
Comandos disponibles:

  ayuda       Mostrar comandos
  neofetch    Información del sistema
  acerca      Información del proyecto
  fecha       Mostrar fecha actual
  limpiar     Limpiar terminal
  echo        Mostrar un mensaje
  ls          Mostrar archivos
  pwd         Mostrar ubicación actual
  whoami      Mostrar usuario actual
`,

neofetch: () => `
       /\\
      /  \\
     / /\\ \\       usuario@linux
    / /__\\ \\      -------------------------
   / ______ \\     Sistema:      Linux Space
  /_/      \\_\\    Distribución: Arch Linux
                  Kernel:       6.x
                  Shell:        Bash
                  Terminal:     Linux Space
                  Entorno:      Libre
                  Estado:       En línea

                  █ █ █ █ █ █ █
`,


    acerca: () => `
Linux Space es un proyecto dedicado al
universo Linux, el software libre y la
personalización tecnológica.

Creado para explorar y aprender.
`,

    fecha: () => new Date().toLocaleString("es-MX"),

    ls: () => `
Documentos/    Descargas/    Imágenes/
Música/        Proyectos/    Escritorio/
`,

        pwd: () => "/home/usuario",

    whoami: () => "usuario",

    hostname: () => "linux-space",

    uname: () => "Linux linux-space 6.x x86_64 GNU/Linux",

    uptime: () => "Sistema activo desde hace 3 horas.",

    date: () => new Date().toString(),

    ping: () => `
PING linux-space
64 bytes from linux-space: tiempo=12 ms
64 bytes from linux-space: tiempo=10 ms
64 bytes from linux-space: tiempo=11 ms
`
};

if (form && input && history && terminal) {

// Ejecutar comandos al presionar Enter
form.addEventListener("submit", function(event) {
    event.preventDefault();

    const value = input.value.trim();

    if (!value) return;

    // Mostrar el comando escrito
    const commandLine = document.createElement("p");

    commandLine.innerHTML =
        `<span class="command-blue">usuario@linux</span>:~$ ${escapeHTML(value)}`;

    history.appendChild(commandLine);

    // Separar comando y argumentos
    const parts = value.split(" ");
    const command = parts[0].toLowerCase();
    const argument = parts.slice(1).join(" ");

    // Procesar comando
if (command === "limpiar" || command === "clear") {
    history.innerHTML = "";

} else if (command === "echo") {
    showOutput(argument);

} else if (command === "theme") {
    changeTheme(argument.toLowerCase());

} else if (commands[command]) {
    showOutput(commands[command]());

} else {
    showOutput(`Comando no encontrado: ${command}`, true);
}

    // Limpiar entrada
    input.value = "";

    // Bajar automáticamente al último comando
    terminal.scrollTop = terminal.scrollHeight;
});


const availableCommands = [
    "ayuda",
    "neofetch",
    "acerca",
    "fecha",
    "limpiar",
    "clear",
    "echo",
    "ls",
    "pwd",
    "whoami"
];

// Autocompletado con Tab
input.addEventListener("keydown", function(event) {

    if (event.key === "Tab") {
        event.preventDefault();

        const value = input.value.trim().toLowerCase();

        if (!value) return;

        const matches = availableCommands.filter(command =>
            command.startsWith(value)
        );

        if (matches.length === 1) {
            input.value = matches[0];
        } else if (matches.length > 1) {
            showOutput(matches.join("    "));
            terminal.scrollTop = terminal.scrollHeight;
        }
    }
});
}






// Mostrar resultados

function showOutput(text, error = false) {
    if (text === null || text === undefined) return;

    const output = document.createElement("pre");

    output.className = error
        ? "command-output command-error"
        : "command-output";

    // Presentación especial de neofetch
    if (text.includes("Distribución: Arch Linux")) {
        output.classList.add("neofetch-output");

        output.innerHTML = `
<span class="neofetch-logo">       /\\
      /  \\
     / /\\ \\</span>       <span class="neofetch-title">usuario@linux</span>
<span class="neofetch-logo">    / /__\\ \\
   / ______ \\
  /_/      \\_\\</span>      <span class="neofetch-separator">-------------------------</span>
                  Sistema:      Linux Space
                  Distribución: <span class="neofetch-blue">Arch Linux</span>
                  Kernel:       6.x
                  Shell:        Bash
                  Terminal:     Linux Space
                  Entorno:      Libre
                  Estado:       <span class="neofetch-green">En línea</span>

                  <span class="neofetch-colors">■ ■ ■ ■ ■ ■ ■</span>
        `;
    } else {
        output.textContent = text;
    }

    history.appendChild(output);
}


// Evitar interpretar texto como HTML
function escapeHTML(text) {
    return text.replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[character]);
}

// MENÚ PARA MÓVILES

const menuToggle = document.getElementById("menu-toggle");
const mainNav = document.getElementById("main-nav");

if (menuToggle && mainNav) {

    menuToggle.addEventListener("click", () => {
        mainNav.classList.toggle("active");
    });

    mainNav.querySelectorAll("a").forEach(link => {
        link.addEventListener("click", () => {
            mainNav.classList.remove("active");
        });
    });

}

actualizarUsuarios();
setInterval(actualizarUsuarios, 15000);