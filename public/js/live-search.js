/**
 * Erreur d'une requête à l'API.
 */
class RequestError extends Error {}

/**
 * @typedef {Object} Shop
 * @property {number} id
 * @property {string} name
 * @property {string} description
 * @property {Object} address
 * @property {number} average_rating
 * @property {Array<string>} categories
 * @property {Object|null} image
 */

/**
 * Recherche, filtre et trie les crèmeries sans recharger la page.
 */
class LiveSearch extends HTMLElement {
    static observedAttributes = ["endpoint"];

    static #defaultEndpoint = "/api/shops";

    /** @type {string} */
    #endpoint = LiveSearch.#defaultEndpoint;

    constructor() {
        super();
    }

    attributeChangedCallback(name, oldValue, newValue) {
        if(name !== "endpoint") {
            return;
        }

        if(newValue !== null && newValue !== undefined) {
            this.#endpoint = newValue;
        } else {
            this.#endpoint = LiveSearch.#defaultEndpoint;
        }
    }

    connectedCallback() {
        const form = this.querySelector("form");

        if(!form) {
            return;
        }
        const select = this.querySelector("#sort");
        const proximityOption = this.#addProximityOption(select);

        const shopsEl = this.#createShopsElement(form);
        const errorEl = this.#createErrorElement();
        shopsEl.before(errorEl);

        form.addEventListener("submit", (event) => {
            this.#searchShops(event, form, select, proximityOption.value, shopsEl, errorEl);
        });
    }

    /**
     * Crée l'option "Proximité" et l'ajoute au select.
     * @param {HTMLSelectElement} select
     * @returns {HTMLOptionElement} Nouvelle option de proximité dans le select.
     */
    #addProximityOption(select) {
        const proximityOption = document.createElement("option");
        proximityOption.value = "proximity";
        proximityOption.textContent = "Proximité";

        select.append(proximityOption);

        return proximityOption;
    }

    /**
     * Ajoute la position de l'usager au formulaire de tri.
     * @param {HTMLFormElement} form
     * @param {HTMLSelectElement} select
     * @param {string} proximityValue
     * @returns {Promise<void>}
     */
    async #sortByProximity(form, select, proximityValue) {
        const latitude = form.querySelector("#latitude");

        if(select.value !== proximityValue || latitude) {
            return;
        }

        try {
            const position = await this.#getCurrentPositionPromise();
            this.#addHiddenInput(form, "latitude", position.coords.latitude);
            this.#addHiddenInput(form, "longitude", position.coords.longitude);
        } catch {
            select.value = "name";
        }
    }

    /**
     * Ajoute un champ caché à un formulaire.
     * @param {HTMLFormElement} form
     * @param {string} name
     * @param {number} value
     * @returns {void}
     */
    #addHiddenInput(form, name, value) {
        const input = document.createElement("input");
        input.type = "hidden";
        input.id = name;
        input.name = name;
        input.value = value;

        form.append(input);
    }

    /**
     * Récupère la position de l'utilisateur avec une Promesse.
     * @returns {Promise<GeolocationPosition>} La position de l'utilisateur.
     */
    #getCurrentPositionPromise() {
        return new Promise((resolve, reject) => {
            navigator.geolocation.getCurrentPosition(
                (position) => resolve(position),
                (error) => reject(error),
            );
        });
    }

    /**
     * Vérifie quelles cases des catégories sont cochées.
     * @param {HTMLFormElement} form
     * @returns {Array<string>}
     */
    #getCheckedCategories(form) {
        const checkedEls = form.querySelectorAll('input[name="categories"]:checked');

        const categories = [];

        for(const checkedEl of checkedEls) {
            categories.push(checkedEl.labels[0].textContent.trim());
        }

        return categories;
    }

    /**
     * Construit une adresse url avec les valeurs du formulaire comme données.
     * @param {string} path
     * @param {FormData} formData
     * @returns {URL}
     */
    #buildUrl(path, formData) {
        const url = new URL(path, window.location.origin);

        for (const [name, value] of formData) {
            url.searchParams.append(name, value);
        }

        return url;
    }

    /**
     * Récupère la liste de crèmeries auprès de l'API.
     * @param {URL} url
     * @returns {Promise<Array<Shop>>}
     * @throws {RequestError}
     */
    async #getShops(url) {
        try {
            const response = await fetch(url, {
                headers: { Accept: "application/json" },
            });

            if(!response.ok) {
                throw new RequestError(`Erreur HTTP : ${response.status}`);
            }

            const data = await response.json();

            if(data === null || !Array.isArray(data.shops)) {
                throw new RequestError("Aucune liste de crèmeries retournée par le serveur.");
            }

            return data.shops;
        } catch(error) {
            if(error instanceof RequestError) {
                throw error;
            }

            if(error instanceof SyntaxError) {
                throw new RequestError("Aucun JSON valide n'a été retourné par le serveur.");
            }

            throw new RequestError("Impossible de joindre le serveur.");
        }
    }

    /**
     * Crée un lien pour une crèmerie.
     * @param {URL} shopUrl
     * @returns {HTMLAnchorElement}
     */
    #createShopLink(shopUrl) {
        const linkEl = document.createElement("a");
        linkEl.className = "shop-card__link";
        linkEl.href = shopUrl.href;

        return linkEl;
    }

    /**
     * Crée une figure de crèmerie.
     * @param {Object} image
     * @param {HTMLAnchorElement} linkEl
     * @returns {HTMLElement}
     */
    #createShopFigure(image, linkEl) {
        const imageEl = document.createElement("img");
        imageEl.className = "shop-card__image";
        imageEl.src = image.url;
        imageEl.alt = image.caption;
        imageEl.loading = "lazy";

        linkEl.append(imageEl);

        const figcaptionEl = document.createElement("figcaption");
        figcaptionEl.className = "shop-card__caption";
        figcaptionEl.append(image.caption);

        const figureEl = document.createElement("figure");
        figureEl.className = "shop-card__figure";

        figureEl.append(linkEl);
        figureEl.append(figcaptionEl);

        return figureEl;
    }

    /**
     * Crée un titre de second niveau.
     * @param {string} name
     * @param {HTMLAnchorElement} linkEl
     * @returns {HTMLHeadingElement}
     */
    #createShopTitle(name, linkEl) {
        linkEl.text = name;

        const titleEl = document.createElement("h2");
        titleEl.className = "shop-card__title";

        titleEl.append(linkEl);

        return titleEl;
    }

    /**
     * Crée une adresse.
     * @param {Object} address
     * @returns {HTMLElement}
     */
    #createShopAddress(address) {
        const addressEl = document.createElement("address");
        addressEl.append(
            address.street,
            document.createElement("br"),
            `${address.city}, ${address.province}`,
        );

        return addressEl;
    }

    /**
     * Crée une liste d'étiquettes pour les catégories d'une crèmerie.
     * @param {Array<string>} categories
     * @param {Array<string>} activeCategories
     * @returns {HTMLUListElement}
     */
    #createShopTags(categories, activeCategories) {
        const listEl = document.createElement("ul");
        listEl.className = "shop-card__tags";

        for(const category of categories) {
            const tagEl = document.createElement("li");
            tagEl.className = "shop-card__tag";

            tagEl.classList.toggle("shop-card__tag--active", activeCategories.includes(category));
            tagEl.textContent = category;
            listEl.append(tagEl);
        }

        return listEl;
    }

    /**
     * Crée une carte pour une crèmerie.
     * @param {Shop} shop
     * @param {Array<string>} activeCategories
     * @returns {HTMLDivElement}
     */
    #createShopCard(shop, activeCategories) {
        const shopUrl = new URL(`/shops/${shop.id}`, window.location.origin);

        const cardBodyEl = document.createElement("article");
        cardBodyEl.className = "shop-card__body";

        if(shop.image) {
            cardBodyEl.append(this.#createShopFigure(shop.image, this.#createShopLink(shopUrl)));
        }

        cardBodyEl.append(this.#createShopTitle(shop.name, this.#createShopLink(shopUrl)), this.#createShopAddress(shop.address));

        if(shop.average_rating) {
            const ratingEl = document.createElement("p");
            ratingEl.className = "shop-card__rating";
            ratingEl.textContent = `Note moyenne : ${shop.average_rating.toFixed(1)}/5`;
            cardBodyEl.append(ratingEl);
        }

        if(shop.description) {
            const descriptionEl = document.createElement("p");
            descriptionEl.className = "shop-card__description";
            descriptionEl.textContent = shop.description;
            cardBodyEl.append(descriptionEl);
        }

        if (shop.categories.length > 0) {
            cardBodyEl.append(this.#createShopTags(shop.categories, activeCategories));
        }

        const cardEl = document.createElement("div");
        cardEl.className = "shop-card";
        cardEl.append(cardBodyEl);

        return cardEl;
    }

    /**
     * Compte et affiche le nombre de crèmeries trouvée(s), en plus de la liste des cartes.
     * @param {Array<Shop>} shops
     * @param {HTMLDivElement} shopsEl
     * @param {Array<string>} activeCategories
     * @returns {void}
     */
    #renderShops(shops, shopsEl, activeCategories) {
        if (shops.length === 0) {
            const noShopsEl = document.createElement("p");
            noShopsEl.textContent = "Aucune crèmerie trouvée.";

            shopsEl.replaceChildren(noShopsEl);
            return;
        }

        const countShopsEl = document.createElement("p");
        countShopsEl.textContent = `${shops.length} crèmeries trouvée(s).`;

        const shopListEl = document.createElement("div");
        shopListEl.className = "shop-list";

        for (const shop of shops) {
            shopListEl.append(this.#createShopCard(shop, activeCategories));
        }

        shopsEl.replaceChildren(countShopsEl, shopListEl);
    }

    /**
     * Crée un conteneur pour les résultats et y insère la liste affichée par le serveur.
     * @param {HTMLFormElement} form
     * @returns {HTMLDivElement}
     */
    #createShopsElement(form) {
        const shopsEl = document.createElement("div");
        shopsEl.id = "shops";

        const messageEl = form.nextElementSibling;
        const listEl = messageEl.nextElementSibling;

        form.after(shopsEl);
        shopsEl.append(messageEl);

        if (listEl !== null && listEl.className === "shop-list") {
            shopsEl.append(listEl);
        }

        return shopsEl;
    }

    /**
     * Crée un élément qui affiche les erreurs d'une recherche.
     * @returns {HTMLParagraphElement}
     */
    #createErrorElement() {
        const errorEl = document.createElement("p");
        errorEl.id = "shops-error";
        errorEl.setAttribute("role", "alert");

        return errorEl;
    }

    /**
     * Bloque le rechargement de la page, construit l'adresse url avec son historique, récupère les crèmeries avec l'API et les affiche.
     * @param {SubmitEvent} event
     * @param {HTMLFormElement} form
     * @param {HTMLSelectElement} select
     * @param {string} proximityValue
     * @param {HTMLDivElement} shopsEl
     * @param {HTMLParagraphElement} errorEl
     * @returns {Promise<void>}
     */
    async #searchShops(event, form, select, proximityValue, shopsEl, errorEl) {
        event.preventDefault();
        errorEl.textContent = "";

        await this.#sortByProximity(form, select, proximityValue);

        const formData = new FormData(form);
        const apiUrl = this.#buildUrl(this.#endpoint, formData);
        const pageUrl = this.#buildUrl(window.location.pathname, formData);

        try {
            const shops = await this.#getShops(apiUrl);

            window.history.pushState(null, "", pageUrl);

            this.#renderShops(shops, shopsEl, this.#getCheckedCategories(form));
        } catch {
            errorEl.textContent = "La liste des crèmeries est irrécupérable.";
        }
    }
}

customElements.define("live-search", LiveSearch);