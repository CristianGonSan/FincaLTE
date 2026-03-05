// Recupera el estado del modo oscuro desde localStorage al cargar la página
if (localStorage.getItem("darkMode") === "enabled") {
    document.documentElement.classList.add("dark");
} else {
    document.documentElement.classList.remove("dark");
}

// Función para alternar el modo oscuro
function toggleDarkMode() {
    document.documentElement.classList.toggle("dark");
    // Guarda el estado actual en localStorage
    if (document.documentElement.classList.contains("dark")) {
        localStorage.setItem("darkMode", "enabled");
    } else {
        localStorage.setItem("darkMode", "disabled");
    }
}
