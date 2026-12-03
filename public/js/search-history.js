/**
 * Élément personnalisé qui conserve les dernières recherches dans localStorage
 * et les affiche lorsque l'utilisateur clique dans le champ de recherche.
 *
 * Attributs :
 * - for : id du champ de recherche associé (requis)
 * - storage-key : clé utilisée dans localStorage (défaut : "searchHistory")
 * - max : nombre maximal de recherches conservées (défaut : 5)
 * - label : titre affiché au-dessus de l'historique (défaut : "Historique")
 */
class SearchHistory extends HTMLElement {
    static observedAttributes = ["for", "storage-key", "max", "label"];

    /** @type {string} */
    #inputId = "";

    /** @type {string} */
    #storageKey = "searchHistory";

    /** @type {number} */
    #max = 5;

    /** @type {string} */
    #label = "Historique";

    /**
     * Met à jour la propriété qui correspond à l'attribut modifié.
     * @param {string} name
     * @param {string|null} oldValue
     * @param {string|null} newValue
     * @returns {void}
     */
    attributeChangedCallback(name, oldValue, newValue) {
        if (name === "for") {
            this.#inputId = newValue ?? "";
        }

        if (name === "storage-key") {
            this.#storageKey = newValue || "searchHistory";
        }

        if (name === "max") {
            this.#max = Number(newValue) || 5;
        }

        if (name === "label") {
            this.#label = newValue || "Historique";
        }
    }

    /**
     * Branche les écouteurs sur le champ de recherche associé.
     * @returns {void}
     */
    connectedCallback() {
        this.input = document.getElementById(this.#inputId);

        if (!this.input) {
            return;
        }

        this.hidden = true;

        this.input.form?.addEventListener("submit", () => {
            this.addToHistory(this.input.value);
        });

        this.input.addEventListener("focus", () => {
            this.showHistory();
        });
    }

    /**
     * Récupère l'historique de recherche et le sépare dans un tableau.
     * @returns {Array<string>} L'historique de recherche.
     */
    getHistory() {
        try {
            const item = localStorage.getItem(this.#storageKey);

            if (item) {
                return item.split("|");
            }
        } catch {
            return [];
        }
        return [];
    }

    /**
     * Ajoute une nouvelle recherche au début de l'historique et la sauvegarde.
     * @param {string} search
     * @returns {void}
     */
    addToHistory(search) {
        try {
            search = search.trim();
            const history = this.getHistory();

            for (const searchTerm of history) {
                if (search.toLowerCase() === searchTerm.toLowerCase()) {
                    return;
                }
            }

            if (!search) {
                return;
            }

            history.unshift(search);

            if (history.length > this.#max) {
                history.pop();
            }

            localStorage.setItem(this.#storageKey, history.join("|"));
        } catch {
            return;
        }

        return;
    }

    /**
     * Affiche l'historique de recherche dans l'élément.
     * @returns {void}
     */
    showHistory() {
        const history = this.getHistory();

        if (history.length === 0) {
            return;
        }

        const p = document.createElement("p");
        p.className = "filter-form__label";
        p.textContent = this.#label;

        const ul = document.createElement("ul");

        history.forEach(searchItem => {
            const li = document.createElement("li");
            const button = document.createElement("button");

            button.type = "button";
            button.textContent = searchItem;

            button.addEventListener("click", () => {
                this.input.value = searchItem;
                this.hidden = true;
            });

            li.appendChild(button);
            ul.appendChild(li);
        });

        this.replaceChildren(p, ul);
        this.hidden = false;
    }
}

customElements.define("search-history", SearchHistory);
