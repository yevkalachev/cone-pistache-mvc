class RequestError extends Error{
}

/** Un element personalisé pour ajouter un bouton qui toggle la visibilité du password */
class PasswordToggle extends HTMLElement {
    static observedAttributes = ["show-label", "hide-label"];
    
    show = "Afficher le mot de passe";
    hide = "Cacher le mot de passe";

    /** @type {HTMLInputElement | null} */
    input = null;

    /** @type {HTMLInputElement | null} */
    button = null;

    constructor() {
        super();
    }

    #update() {
        const visible = this.input.type === "text";
        this.button.setAttribute("aria-pressed", String(visible));
        this.button.setAttribute("aria-label", visible ? this.hide : this.show);
    }

    connectedCallback() {
        this.input = this.querySelector("input");
        if (!this.input) return;

        this.button = document.createElement("button");
        this.button.type = "button";
        this.button.className = "auth-page__toggle";
        this.button.addEventListener("click", () => {
            this.input.type = this.input.type === "password" ? "text" : "password";
            this.#update();
        });

        this.#update();

        this.append(this.button);
    }

    attributeChangedCallback(name, oldValue, newValue) {
        if(name === "show-label"){
            this.show = newValue ?? "Afficher le mot de passe";
        } else {
            this.hide = newValue ?? "Cacher le mot de passe";
        }
        if(!this.button) return;
        this.#update();
    }
}

customElements.define("password-toggle", PasswordToggle);

/**
 * 
 * update le message de validation du password a chaque touche entrée.
 */
function main() {
    const input = document.querySelector('#password');

    if (!input) {
        return;
    }

    const message = document.querySelector('.auth-page__hint');

    if (!message) {
        return;
    }

    const defaultMessage = message.textContent;

    input.addEventListener('input', () => updateMessage(input, message, defaultMessage));
}
/**
 * Envoie le password au server pour la validation
 * 
 * @param {string} password 
 * @returns {Promise<response>}
 */
async function PasswordValidation(password) {
    const urlPartiel = "/api/account/password/validate";
    const url = new URL(urlPartiel, window.location.origin);

    try {
        return await fetch (url, {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({ password: password }),
        });
    } catch {
        throw new RequestError("Serveur inaccessible");
    }
}

/**
 * S'assure que la reponse est valide et retourne le message de validation de password.
 * @param {string} password 
 * @returns {Promise<PasswordValidation>} 
 */
async function checkPassword(password) {
    const valid = 200;
    const invalid = 422;
    const response = await PasswordValidation(password);

    if(response.status !== invalid && response.status !== valid) {
        throw new RequestError(`HTTP error: ${response.status}`);
    }

    try {
        return await response.json();
    } catch {
        throw new RequestError("Reponse invalide");
    }
}

/**
 * Mets a jour le message de validation du password
 * @param {HTMLInputElement} input 
 * @param {HTMLElement} message 
 * @param {HTMLElement} defaultMessage 
 */
async function updateMessage(input, message, defaultMessage) {
    try {
        const validation = await checkPassword(input.value);
        message.textContent = validation.valid
            ? "Mot de passe valide"
            : validation.field_errors.password;

    } catch(error) {

        if(!(error instanceof RequestError)) {
            throw error;
        }

        message.textContent = defaultMessage;
    }
}




// /**
//  * Crée le bouton pour toggle la visibilité du password
//  * @returns 
//  */
// function createButton () {
//     const buttonAfficher = document.createElement("button");
//     buttonAfficher.type = "button";
//     buttonAfficher.className = "auth-page__toggle";
//     buttonAfficher.setAttribute("aria-label", "Afficher le mot de passe");
//     buttonAfficher.setAttribute("aria-pressed", "false");
//     const inputPassword = document.querySelector('[type=password]');
//     inputPassword.after(buttonAfficher);
//     return buttonAfficher;
// }

// /**
//  * Toggle la visibilité du password
//  * @param {HTMLInputElement} buttonAfficher 
//  */
// function visibilityToggle (buttonAfficher) {
//     buttonAfficher.addEventListener("click", 
//         () => {
//             const input = document.querySelector('#password');
//             const show = input.type === "password";
//             input.type = show ? "text" : "password";
//             buttonAfficher.setAttribute("aria-pressed", String(show));
//             buttonAfficher.setAttribute("aria-label", show ? "Cacher le mot de passe" : "Afficher le mot de passe"
//         );
//     });
// }

// visibilityToggle(createButton())

main();
