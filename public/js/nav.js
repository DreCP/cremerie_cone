
/**
 * Initialise la navigation, le bouton de thème
 * et le lien de la page actuelle.
 *
 * @returns {void}
 */
function main() {
    loadTheme();

    const button = document.createElement("button");
    button.type = "button";
    button.className = "nav__theme";

    const icon = document.createElement("img");
    icon.alt = "";
    button.append(icon);

    updateThemeButton(button, icon);

    button.addEventListener("click", () => {
        toggleTheme();
        updateThemeButton(button, icon);
    });

    const navTop = document.querySelector(".nav__top");
    navTop?.insertBefore(button, navTop.querySelector(".nav__separator"));

    highlightCurrentPage();
}

/**
 * Applique le thème sauvegardé ou le thème du système.
 * @returns {void}
 */
function loadTheme() {
    const savedTheme = localStorage.getItem("theme");

    if (savedTheme === "dark" || savedTheme === "light") {
        document.documentElement.dataset.theme = savedTheme;
    } else {
        const prefersDark = window.matchMedia(
            "(prefers-color-scheme: dark)"
        ).matches;

        document.documentElement.dataset.theme =
            prefersDark ? "dark" : "light";
    }
}

/**
 * Change le thème et sauvegarde le nouveau choix.
 *
 * @returns {void}
 */
function toggleTheme() {
    const isDark = document.documentElement.dataset.theme === "dark";
    const newTheme = isDark ? "light" : "dark";

    document.documentElement.dataset.theme = newTheme;
    localStorage.setItem("theme", newTheme);
}

/**
 * Met à jour l'icône et le texte accessible
 * du bouton selon le thème actuel.
 *
 * @param {HTMLButtonElement} button - Bouton de changement de thème.
 * @param {HTMLImageElement} icon - Image du bouton.
 * @returns {void}
 */
function updateThemeButton(button, icon) {
    const isDark = document.documentElement.dataset.theme === "dark";

    
    icon.src = isDark ? "/public/images/icons/sun.svg" : "/public/images/icons/moon.svg";


    button.setAttribute(
        "aria-label",
        isDark ? "Activer le mode clair" : "Activer le mode sombre"
    );

    button.title = isDark ? "Mode clair" : "Mode sombre";
}

/**
 * Met en évidence le lien de navigation
 * correspondant à la page actuelle.
 *
 * @returns {void}
 */
function highlightCurrentPage() {
    const links = document.querySelectorAll(".nav__link");

    links.forEach((link) => {
        if (link.pathname === window.location.pathname) {
            link.setAttribute("aria-current", "page");
        }
    });
}

main();
