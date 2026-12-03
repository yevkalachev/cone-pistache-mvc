/**
 * Un élément personnalisé pour afficher l'aperçu de l'image d'une adresse
 */
class ImagePreview extends HTMLElement {
  static observedAttributes = ['error-message', 'image-alt'];

  messageErreur = "Cette adresse ne contient pas d'image valide.";
  texteAlt = 'Aperçu de l’image';

  /** @type {HTMLDivElement | null} */
  champURL = null;

  /** @type {HTMLDivElement | null} */
  apercu = null;

  constructor() {
    super();
  }

  /**
   * Valide une adresse d'image et affiche son aperçu
   *
   * @returns {Promise<void>}
   */
  async #afficherApercu() {
    const adresse = this.champURL.value.trim();
    this.apercu.replaceChildren();

    if(adresse ==='') {
      return;
    }

    let url;

    try {
      url = new URL(adresse);

      if(url.protocol !== 'http:' && url.protocol !== 'https:') {
        throw new TypeError("Le protocole de l'adresse est invalide.");
      }
    } catch (erreur) {
      const message = document.createElement('p');
      message.textContent = this.messageErreur;
      this.apercu.appendChild(message);
      return;
    }

    const image = document.createElement('img');
    image.src = url.href;
    image.alt = this.texteAlt;

    try {
      await image.decode();

      if(this.champURL.value.trim() === adresse) {
        this.apercu.appendChild(image);
      }
    } catch {
      if(this.champURL.value.trim() === adresse) {
        const message = document.createElement('p');
        message.textContent = this.messageErreur;
        this.apercu.appendChild(message);
      }
    }
  }

  connectedCallback() {
    this.champURL = this.querySelector('input');
    if(!this.champURL) return;

    this.apercu = document.createElement('div');
    this.apercu.className = 'image-preview';
    this.champURL.after(this.apercu);

    this.champURL.addEventListener('input', () => this.#afficherApercu());

    if(this.champURL.value !== '') {
      this.#afficherApercu();
    }
  }

  attributeChangedCallback(name, oldValue, newValue) {
    if(name === 'error-message') {
      this.messageErreur = newValue ?? "Cette adresse ne contient pas d'image valide.";
    } else {
      this.texteAlt = newValue ?? 'Aperçu de l’image';
    }
  }
}

customElements.define('image-preview', ImagePreview);
  