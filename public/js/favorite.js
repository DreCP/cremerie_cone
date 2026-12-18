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
                    afficherNotification("Retiré de vos favoris", false);
                } else {
                    // ce n'était pas un favori, on vient de l'ajouter
                    form.setAttribute("action", action + "/delete");
                    image.src = image.src.replace("heart-outline", "heart-filled");
                    bouton.title = "Retirer des favoris";
                    afficherNotification("Ajouté à vos favoris", false);
                }

                bouton.setAttribute("aria-label", bouton.title);
            } catch (error) {
                afficherNotification(error.message, true);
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
        throw new RequestError("Impossible de communiquer avec le serveur");
    }

    // La session a expiré : le serveur a redirigé vers la connexion
    if (response.redirected && new URL(response.url).pathname.endsWith("/login")) {
        throw new RequestError("Votre session a expiré, reconnectez-vous");
    }

    if (!response.ok) {
        throw new RequestError("Le favori n'a pas pu être enregistré");
    }
}

const DUREE_NOTIFICATION = 3000;
let delaiNotification;

/**
 * Affiche une notification qui disparaît toute seule.
 *
 * @param {string} texte
 * @param {boolean} estErreur
 */
function afficherNotification(texte, estErreur) {
    let notification = document.querySelector("#favorite-toast");

    // Créée une seule fois, puis réutilisée
    if (!notification) {
        notification = document.createElement("div");
        notification.id = "favorite-toast";
        notification.className = "toast";
        notification.setAttribute("role", "status");
        document.body.append(notification);
    }

    notification.textContent = texte;
    notification.classList.toggle("toast--error", estErreur);
    notification.classList.add("toast--visible");

    // Un nouveau clic redémarre le compte à rebours
    clearTimeout(delaiNotification);

    delaiNotification = setTimeout(() => {
        notification.classList.remove("toast--visible");
    }, DUREE_NOTIFICATION);
}