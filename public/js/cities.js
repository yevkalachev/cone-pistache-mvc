
/**
 * Point d'entrée.
 * @returns {void}
 */
function main() {
    const provinceSelect = document.getElementById("province_id");
    const citySelect = document.getElementById("city_id");

    if (!provinceSelect || !citySelect) {
        return;
    }

    // Mémorise toutes les options de villes présentes au chargement,
    // car elles seront perdues dès qu'on videra le select.
    const toutesLesVilles = [...citySelect.options].map((option) => ({
        value: option.value,
        text: option.textContent
    }));

    // En mode "édition", une ville est déjà présélectionnée.
    const villeSelectionnee = citySelect.value;

    // Premier filtrage si une province est déjà sélectionnée.
    if (provinceSelect.value) {
        filtrerVilles(
            provinceSelect.value,
            citySelect,
            toutesLesVilles,
            villeSelectionnee
        );
    }

    // Refiltre à chaque changement de province.
    provinceSelect.addEventListener("change", () => {
        filtrerVilles(
            provinceSelect.value,
            citySelect,
            toutesLesVilles
        );
    });
}
main();

/**
 * Récupère les IDs de villes d'une province et filtre le select.
 *
 * @param {string} provinceId - ID de la province sélectionnée.
 * @param {HTMLSelectElement} citySelect - Le select des villes.
 * @param {Array<{value: string, text: string}>} toutesLesVilles - Toutes les options.
 * @param {string} [villeSelectionnee] - Ville à resélectionner.
 * @returns {Promise<void>}
 */
async function filtrerVilles(provinceId, citySelect, toutesLesVilles, villeSelectionnee) {
    citySelect.innerHTML = "";
    ajouterOption(citySelect, "", "Choisir une ville");

    if (!provinceId) {
        return;
    }

    let idsVilles;

    try {
        idsVilles = await fetchCityIds(provinceId);
    } catch (error) {
        citySelect.innerHTML = "";
        ajouterOption(citySelect, "", "Impossible de charger les villes");
        return;
    }

    for (const ville of toutesLesVilles) {
        if (ville.value && idsVilles.includes(ville.value)) {
            ajouterOption(citySelect, ville.value, ville.text);
        }
    }

    if (villeSelectionnee && idsVilles.includes(villeSelectionnee)) {
        citySelect.value = villeSelectionnee;
    }
}

/**
 * Envoie une requête POST /api/cities et lit la réponse JSON.
 *
 * @param {string} provinceId - ID de la province.
 * @returns {Promise<Array<string>>} Tableau d'IDs de villes.
 * @throws {Error} Si la requête HTTP échoue.
 */
async function fetchCityIds(provinceId) {
    const url = new URL("/api/cities", window.location.origin);

    const response = await fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ province_id: provinceId })
    });

    if (!response.ok) {
        throw new Error(`Erreur HTTP ${response.status}`);
    }

    const data = await response.json();

    if (!data || !Array.isArray(data.city_ids)) {
        throw new Error("Réponse invalide");
    }

    return data.city_ids.map(String);
}

/**
 * Ajoute une option dans un select.
 *
 * @param {HTMLSelectElement} select
 * @param {string} valeur
 * @param {string} texte
 * @returns {void}
 */
function ajouterOption(select, valeur, texte) {
    const option = document.createElement("option");
    option.value = valeur;
    option.textContent = texte;
    select.appendChild(option);
}
