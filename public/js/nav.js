/**
 * Initialise la fonctionnalité du mode sombre.
 *
 * @returns {void}
 */
function main() {
    const darkModeClass = 'dark-mode';
    const buttonClass = 'dark-mode-button';
    const navList = document.querySelector('.nav-list');

    if (!navList) {
        return;
    }

    const button = createDarkModeButton(buttonClass);
    const item = document.createElement('li');
    item.classList.add('nav-list__item');
    item.append(button);

    navList.append(item);

    const savedTheme = localStorage.getItem('theme');

    if (savedTheme === 'dark') {
        document.body.classList.add(darkModeClass);
        button.setAttribute("aria-label", "Mode clair");
    }

    button.addEventListener("click", () => {
        toggleDarkMode(button, darkModeClass);
    });
}

main();

/**
 * Crée le bouton du mode sombre.
 *
 * @param {string} buttonClass - Classe CSS du bouton.
 * @returns {HTMLButtonElement} Le bouton créé.
 */
function createDarkModeButton(buttonClass) {
    const button = document.createElement("button");
    const icon = document.createElement("img");

    icon.src = "/public/images/mode-sombre.svg";
    icon.alt = "Mode sombre";
    icon.classList.add("dark-mode-icon");

    button.type = "button";
    button.setAttribute("aria-label", "Mode sombre");
    button.classList.add(buttonClass);
    button.append(icon);

    return button;
}

/**
 * Active ou désactive le mode sombre.
 *
 * @param {HTMLButtonElement} button - Le bouton du mode sombre.
 * @param {string} darkModeClass - Classe CSS du mode sombre.
 * @returns {void}
 */
function toggleDarkMode(button, darkModeClass) {
    const darkModeEnabled =
        document.body.classList.toggle(darkModeClass);

    localStorage.setItem(
        'theme',
        darkModeEnabled ? 'dark' : 'light'
    );

    button.setAttribute(
        "aria-label",
        darkModeEnabled ? "Mode clair" : "Mode sombre"
    );
}
