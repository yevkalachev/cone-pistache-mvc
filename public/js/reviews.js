
/**
 * Trouve le lien "Publier un avis" puis le remplace
 * grâce à la fonction handleReviewLinkClick.
 * @returns {void}
 */
function main() {
    const reviewLinkEl = document.querySelector('a[href$="/reviews/create"]');
    if (reviewLinkEl === null) return;

    reviewLinkEl.addEventListener("click", handleReviewLinkClick);
}

main();

/**
 * Construit et retourne un form.
 * @param {string} shopId
 * @returns {HTMLFormElement}
 */
function createReviewForm(shopId){

    const form = document.createElement("form");
    form.className = "site-form review-form";
    form.method = "post";

    const url = new URL(`/shops/${encodeURIComponent(shopId)}/reviews`, window.location.origin);
    form.action = url.href;

    const divOptions = document.createElement("div");
    const divText = document.createElement("div");
    const divActions = document.createElement("div");
    divOptions.className = "site-form-field";
    divText.className = "site-form-field";
    divActions.className = "review-form__actions";
    form.append(divOptions);
    form.append(divText);
    form.append(divActions);

    const button = document.createElement("button");
    button.className = "site-button";
    button.type = "submit";
    button.textContent = "Publier l'avis";
    divActions.append(button);

    const labelNote = document.createElement("label");
    labelNote.className = "site-form-label";
    labelNote.textContent = "Note";
    labelNote.htmlFor = "rating";
    divOptions.append(labelNote);

    const select = document.createElement("select");
    select.className = "site-form-input";
    select.id = "rating";
    select.name = "rating";
    select.required = true;
    divOptions.append(select);

    const optionVide = document.createElement("option");
    optionVide.value = "";
    optionVide.textContent = "Choisir une note";
    select.append(optionVide);

    for (let i = 1; i <= 5; i++) {
        const option = document.createElement("option");
        option.value = i;
        option.textContent = `${i}/5`;
        select.append(option);
    }

    const labelAvis = document.createElement("label");
    labelAvis.className = "site-form-label";
    labelAvis.textContent = "Avis";
    labelAvis.htmlFor = "text";
    divText.append(labelAvis);

    const textArea = document.createElement("textarea");
    textArea.className = "site-form-input review-form__text";
    textArea.id = "text";
    textArea.name = "text";
    textArea.rows = 8;
    textArea.required = true;
    divText.append(textArea);

    const errorEl = document.createElement("p");
    errorEl.className = "site-form-error review-form__error";
    form.append(errorEl);

    return form;
}

/**
 * Envoie l'avis au serveur et retire le formulaire en cas de succès.
 *
 * @param {SubmitEvent} event
 * @returns {Promise<void>}
 */
async function handleReviewSubmit(event){
    event.preventDefault();
    const form = event.currentTarget;
    if (!(form instanceof HTMLFormElement)) return;

    const errorEl = form.querySelector(".review-form__error");
    errorEl.textContent = "";

    try {
        const url = new URL(form.action);

        const response = await fetch(url, {
            method: form.method,
            body: new URLSearchParams(new FormData(form)),
        });

        if (!response.ok) {
            throw new Error(`Erreur HTTP ${response.status}`);
        }

        form.remove();

    } catch (error) {
        errorEl.textContent = "Impossible de publier l'avis.";
    }
}

/**
 * Remplace le lien par le formulaire d'avis,
 * et intercepte sa soumission.
 *
 * @param {Event} event
 * @returns {void}
 */
function handleReviewLinkClick(event) {
    const link = event.currentTarget;

    if (!(link instanceof HTMLAnchorElement)) return;

    try {
        const url = new URL(link.href);
        const shopId = url.pathname.split("/")[2];

        if (!shopId) {
            throw new Error("Identifiant de la crèmerie manquant.");
        }

        const reviewFormEl = createReviewForm(shopId);

        event.preventDefault();
        link.replaceWith(reviewFormEl);
        reviewFormEl.addEventListener("submit", handleReviewSubmit);

    } catch (error) {
        // Laisse le navigateur suivre le lien original.
    }
}
