class RequestError extends Error {}

// Élément perso pour ajouter ou retirer une crèmerie des favoris sans recharger la page
class FavoriteToggle extends HTMLElement {
    constructor() {
        super();
    }

    connectedCallback() {
        const form = this.querySelector("form");
        if (!form) return;

        const bouton = form.querySelector("button");
        const image = form.querySelector("img");

        form.addEventListener("submit", async (event) => {
            event.preventDefault();

            try {
                await envoyerFavori(form);

                const action = form.getAttribute("action");

                if (action.endsWith("/delete")) {
                    // c'était un favori, on vient de le retirer
                    form.setAttribute("action", action.replace("/delete", ""));
                    image.src = image.src.replace("heart-filled", "heart-outline");
                    bouton.title = "Ajouter aux favoris";
                } else {
                    // ce n'était pas un favori, on vient de l'ajouter
                    form.setAttribute("action", action + "/delete");
                    image.src = image.src.replace("heart-outline", "heart-filled");
                    bouton.title = "Retirer des favoris";
                }

                bouton.setAttribute("aria-label", bouton.title);
            } catch (error) {
                console.error(error);
            }
        });
    }
}

customElements.define("favorite-toggle", FavoriteToggle);

/**
 * Envoie le formulaire des favoris au serveur.
 *
 * @param {HTMLFormElement} form
 * @throws {RequestError}
 */
async function envoyerFavori(form) {
    let response;

    try {
        response = await fetch(form.action, {
            method: form.method,
            body: new FormData(form),
        });
    } catch {
        throw new RequestError("Impossible de communiquer avec le serveur.");
    }

    if (!response.ok) {
        throw new RequestError(`Erreur HTTP : ${response.status}`);
    }
}