/**
 * Amélioration progressive des champs d'image répétables sur les
 * formulaires de création / édition de crèmerie.
 *
 * Sans JavaScript : les trois groupes rendus par le serveur restent
 * visibles et soumissibles (validation serveur).
 *
 * Avec JavaScript : un élément personnalisé <repeatable-fields> gère
 * l'affichage progressif des groupes (1 → 3). Les groupes masqués sont
 * DÉSACTIVÉS pour ne pas soumettre de valeurs obsolètes.
 */

/** Tag de l'élément personnalisé (doit contenir un tiret). */
const TAG_NAME = "repeatable-fields";

/** Bornes par défaut (1 obligatoire, 3 max, alignées sur le template). */
const DEFAULT_MIN = 1;
const DEFAULT_MAX = 3;

/** Sélecteur de l'input URL de la première image (ancre du fieldset). */
const IMAGE_URL_SELECTOR = 'input[id^="image"][id$="_url"]';

/** Contrôles de formulaire à désactiver dans les groupes masqués. */
const FORM_CONTROL_SELECTOR = "input, select, textarea";

/** Marqueur du conteneur de boutons (exclu des groupes). */
const CONTROLS_ATTRIBUTE = "data-repeatable-controls";

/**
 * Élément personnalisé qui affiche progressivement des groupes de
 * champs répétables rendus par le serveur.
 *
 * Les groupes sont présents dans le DOM initial ; le composant ne fait
 * que les révéler/masquer et ajouter les boutons de contrôle.
 *
 * @example
 *   <repeatable-fields min="1" max="3">
 *     <div>…groupe 1…</div>
 *     <div>…groupe 2…</div>
 *     <div>…groupe 3…</div>
 *   </repeatable-fields>
 */
class RepeatableFields extends HTMLElement {
  /**
   * Initialise le composant à son insertion dans le DOM.
   *
   * @returns {void}
   */
  connectedCallback() {
    if (this.initialized) {
      return;
    }
    this.initialized = true;

    // display:inline par défaut sur les tags inconnus → on force block
    // pour que les groupes s'empilent correctement.
    this.style.display = "block";

    this.min = this.readIntAttribute("min", DEFAULT_MIN);
    this.max = this.readIntAttribute("max", DEFAULT_MAX);
    this.groups = this.collectGroups();

    if (this.groups.length === 0) {
      console.error(`<${TAG_NAME}> : aucun groupe à répéter.`);
      return;
    }

    // Borne les valeurs aux groupes réellement présents.
    this.min = Math.min(this.min, this.groups.length);
    this.max = Math.min(this.max, this.groups.length);
    this.visibleCount = this.computeInitialVisibleCount();

    this.appendChild(this.createControls());
    this.update();
  }

  /**
   * Lit un attribut entier avec valeur de repli.
   *
   * @param {string} name - Nom de l'attribut.
   * @param {number} fallback - Valeur par défaut.
   * @returns {number}
   */
  readIntAttribute(name, fallback) {
    const value = Number.parseInt(this.getAttribute(name) ?? "", 10);
    return Number.isInteger(value) && value >= 0 ? value : fallback;
  }

  /**
   * Récupère les groupes d'enfants directs (hors boutons).
   *
   * @returns {HTMLElement[]}
   */
  collectGroups() {
    return Array.from(this.children).filter(
        (child) => !child.hasAttribute(CONTROLS_ATTRIBUTE)
    );
  }

  /**
   * Calcule le nombre initial de groupes visibles.
   *
   * En édition, un groupe qui contient déjà une URL renseignée doit
   * rester visible : sinon l'utilisateur·rice ne verrait pas (ni ne
   * pourrait corriger) les images existantes.
   *
   * @returns {number}
   */
  computeInitialVisibleCount() {
    let visible = this.min;
    this.groups.forEach((group, index) => {
      if (index < this.min) {
        return;
      }
      const urlInput = group.querySelector(IMAGE_URL_SELECTOR);
      if (urlInput && urlInput.value.trim() !== "") {
        visible = index + 1;
      }
    });
    return Math.min(visible, this.groups.length);
  }

  /**
   * Crée le conteneur avec les boutons d'ajout et de retrait.
   *
   * @returns {HTMLDivElement}
   */
  createControls() {
    const container = document.createElement("div");
    container.className = "repeatable-fields__controls";
    container.setAttribute(CONTROLS_ATTRIBUTE, "");

    this.addButton = this.createButton(
        "Ajouter",
        "Ajouter une image",
        () => this.add()
    );
    this.removeButton = this.createButton(
        "Retirer",
        "Retirer la dernière image",
        () => this.remove()
    );

    container.append(this.addButton, this.removeButton);
    return container;
  }

  /**
   * Crée un bouton d'action (type=button pour ne pas soumettre).
   *
   * @param {string} label - Texte visible.
   * @param {string} ariaLabel - Libellé accessible.
   * @param {() => void} onClick - Gestionnaire de clic.
   * @returns {HTMLButtonElement}
   */
  createButton(label, ariaLabel, onClick) {
    const button = document.createElement("button");
    button.type = "button";
    button.textContent = label;
    button.setAttribute("aria-label", ariaLabel);
    button.className = "site-button repeatable-fields__button";
    button.addEventListener("click", onClick);
    return button;
  }

  /**
   * Rend visible un groupe supplémentaire si possible.
   *
   * @returns {void}
   */
  add() {
    if (this.visibleCount >= this.max) {
      return;
    }
    this.visibleCount += 1;
    this.update();
  }

  /**
   * Masque le dernier groupe visible si possible.
   *
   * @returns {void}
   */
  remove() {
    if (this.visibleCount <= this.min) {
      return;
    }
    this.visibleCount -= 1;
    this.update();
  }

  /**
   * Applique l'état courant : visibilité des groupes et état des boutons.
   *
   * @returns {void}
   */
  update() {
    this.groups.forEach((group, index) => {
      const visible = index < this.visibleCount;
      group.hidden = !visible;
      this.setGroupEnabled(group, visible);
    });
    this.addButton.disabled = this.visibleCount >= this.max;
    this.removeButton.disabled = this.visibleCount <= this.min;
  }

  /**
   * Active ou désactive les contrôles d'un groupe.
   *
   * Désactiver (plutôt que masquer seul) empêche la soumission de
   * valeurs obsolètes quand l'utilisateur·rice retire un groupe.
   *
   * @param {HTMLElement} group
   * @param {boolean} enabled
   * @returns {void}
   */
  setGroupEnabled(group, enabled) {
    group.querySelectorAll(FORM_CONTROL_SELECTOR).forEach((control) => {
      control.disabled = !enabled;
    });
  }
}

/**
 * Point d'entrée : améliore progressivement le fieldset des images.
 *
 * Toute erreur est capturée pour ne pas empêcher le chargement des
 * autres scripts du formulaire ; le HTML d'origine reste fonctionnel.
 *
 * @returns {void}
 */
function main() {
  try {
    definirElementPersonnalise();
    const fieldset = trouverFieldsetImages();
    if (!fieldset) {
      return;
    }
    remplacerParComposant(fieldset);
  } catch (error) {
    console.error(
        `<${TAG_NAME}> : échec de l'amélioration progressive.`,
        error
    );
  }
}
main();

/**
 * Enregistre l'élément personnalisé si ce n'est pas déjà fait.
 *
 * @returns {void}
 */
function definirElementPersonnalise() {
  if (!customElements.get(TAG_NAME)) {
    customElements.define(TAG_NAME, RepeatableFields);
  }
}

/**
 * Trouve le fieldset des images à améliorer.
 *
 * @returns {HTMLFieldSetElement|null}
 */
function trouverFieldsetImages() {
  const urlInput = document.querySelector(IMAGE_URL_SELECTOR);
  if (!urlInput) {
    return null;
  }
  const fieldset = urlInput.closest("fieldset");
  if (!fieldset || fieldset.querySelector(TAG_NAME)) {
    return null;
  }
  return fieldset;
}

/**
 * Enveloppe les groupes du fieldset dans un <repeatable-fields>.
 *
 * @param {HTMLFieldSetElement} fieldset
 * @returns {void}
 */
function remplacerParComposant(fieldset) {
  const groups = extraireGroupes(fieldset);
  if (groups.length === 0) {
    return;
  }
  const composant = creerComposant(groups);
  fieldset.appendChild(composant);
}

/**
 * Extrait les groupes d'image du fieldset (hors <legend>).
 *
 * @param {HTMLFieldSetElement} fieldset
 * @returns {HTMLElement[]}
 */
function extraireGroupes(fieldset) {
  const legend = fieldset.querySelector(":scope > legend");
  return Array.from(fieldset.children).filter(
      (child) => child !== legend
  );
}

/**
 * Crée l'élément <repeatable-fields> contenant les groupes fournis.
 *
 * @param {HTMLElement[]} groups
 * @returns {HTMLElement}
 */
function creerComposant(groups) {
  const repeatable = document.createElement(TAG_NAME);
  repeatable.setAttribute("min", String(DEFAULT_MIN));
  repeatable.setAttribute("max", String(groups.length));

  groups.forEach((group) => repeatable.appendChild(group));
  return repeatable;
}

