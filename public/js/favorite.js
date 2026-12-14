/**
 * Élément personnalisé qui ajoute ou retire une crèmerie des favoris
 * sans recharger la page. Il enveloppe le formulaire des favoris :
 * sans JavaScript, le formulaire fonctionne quand même normalement.
 *
 * Attributs :
 * - favorite : présent si la crèmerie est déjà dans les favoris
 * - add-label : texte du bouton pour ajouter (défaut : "Ajouter aux favoris")
 * - remove-label : texte du bouton pour retirer (défaut : "Retirer des favoris")
 */
class FavoriteToggle extends HTMLElement {
    /** @type {HTMLFormElement | null} */
    form = null;

    /** @type {HTMLButtonElement | null} */
    button = null;

    /** @type {HTMLParagraphElement | null} */
    message = null;

    /**
     * Branche l'écouteur sur le formulaire et crée la zone de message.
     * @returns {void}
     */
    connectedCallback() {
        this.form = this.querySelector("form");

        if (!this.form) {
            return;
        }

        this.button = this.form.querySelector("button");

        this.message = document.createElement("p");
        this.message.className = "favorite-message";
        this.message.setAttribute("aria-live", "polite");
        this.append(this.message);

        this.form.addEventListener("submit", (event) => {
            this.toggleFavorite(event);
        });

        this.update();
    }

    /**
     * @returns {boolean} Vrai si la crèmerie est dans les favoris.
     */
    get isFavorite() {
        return this.hasAttribute("favorite");
    }

    /**
     * @returns {string} Le texte du bouton pour ajouter.
     */
    get addLabel() {
        return this.getAttribute("add-label") || "Ajouter aux favoris";
    }

    /**
     * @returns {string} Le texte du bouton pour retirer.
     */
    get removeLabel() {
        return this.getAttribute("remove-label") || "Retirer des favoris";
    }

    /**
     * Met à jour l'action du formulaire et le texte du bouton.
     * @returns {void}
     */
    update() {
        const url = new URL(this.form.action);
        url.pathname = url.pathname.replace(/\/delete$/, "");

        if (this.isFavorite) {
            url.pathname = url.pathname + "/delete";
            this.button.textContent = this.removeLabel;
        } else {
            this.button.textContent = this.addLabel;
        }

        this.form.action = url.href;
        this.button.setAttribute("aria-pressed", String(this.isFavorite));
    }

    /**
     * Envoie le formulaire avec fetch puis actualise l'état du favori.
     * @param {SubmitEvent} event
     * @returns {Promise<void>}
     */
    async toggleFavorite(event) {
        event.preventDefault();

        this.button.disabled = true;
        this.message.textContent = "";

        try {
            const response = await fetch(this.form.action, {
                method: "POST",
                headers: {
                    "Accept": "application/json"
                },
                body: new FormData(this.form)
            });

            if (!response.ok) {
                throw new Error(`Erreur HTTP ${response.status}`);
            }

            const data = await response.json();

            if (!data.success || typeof data.favorite !== "boolean") {
                throw new Error("Réponse invalide");
            }

            this.toggleAttribute("favorite", data.favorite);
            this.update();

            if (this.isFavorite) {
                this.message.textContent = "La crèmerie a été ajoutée à vos favoris.";
            } else {
                this.message.textContent = "La crèmerie a été retirée de vos favoris.";
            }
        } catch (error) {
            this.message.textContent = "L'opération n'a pas fonctionné. Veuillez réessayer.";
        } finally {
            this.button.disabled = false;
        }
    }
}

customElements.define("favorite-toggle", FavoriteToggle);
