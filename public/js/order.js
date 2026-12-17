"use strict";

/**
 * Initialise le calcul dynamique de la commande.
 * @returns {void}
 */
function main() {
    const form = document.querySelector(".order-create");

    if (!form) {
        return;
    }

    form.addEventListener("input", () => {
        updateTotal(form);
    });

    updateTotal(form);

    const elements = form.querySelectorAll(
        ".order-create__subtotal-heading, " +
        ".order-create__subtotal, " +
        ".order-create__total"
    );

    elements.forEach(element => {
        element.hidden = false;
    });
}

/**
 * Calcule les sous-totaux et le montant total.
 * @param {HTMLFormElement} form
 * @returns {void}
 */
function updateTotal(form) {
    const inputs = form.querySelectorAll(".order-create__quantity");
    const totalElement = form.querySelector(".order-create__total span");

    let total = 0;
    let isValid = true;

    inputs.forEach(input => {
        const price = Number(input.dataset.priceCents);
        const quantity = Number(input.value);

        const row = input.closest("tr");
        const subtotalElement = row.querySelector(".order-create__subtotal");

        if (!input.validity.valid) {
            subtotalElement.textContent = "—";
            isValid = false;
            return;
        }

        const subtotal = price * quantity;

        subtotalElement.textContent = formatPrice(subtotal);

        total += subtotal;
    });

    totalElement.textContent = isValid ? formatPrice(total) : "—";
}

/**
 * Convertit un montant en cents en dollars canadiens.
 * @param {number} amount
 * @returns {string}
 */
function formatPrice(amount) {
    return (amount / 100).toLocaleString("fr-CA", {
        style: "currency",
        currency: "CAD"
    });
}

main();
