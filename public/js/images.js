/**
 * Retourne les images de div dans un fieldset
 * @param {HTMLFieldSetElement} fieldset
 * @returns {NodeList}
 */

function getImages(fieldset) {
    return fieldset.querySelectorAll(".shop-form__image");
}

/**
 * Masque les images de div dans un fieldset
 * @param {HTMLFieldSetElement} div
 * @returns {void}
 */

function masqueImages(div) {
    for (const input of div.querySelectorAll("input")) {
        input.value = "";
    }
    div.hidden = true;
}

/**
 * Affiche une image de div dans le fieldset
 * @param {HTMLElement} div
 * @returns {void}
 */

function afficherImage(div) {
    div.hidden = false;
}

/**
 * Compte les images de div dans le fieldset
 * @param {NodeList} divs
 * @returns {number}
 */

function compterImges(divs) {
    return [...divs].filter((div) => !div.hidden).length;
}

/**
 * Met a jour le bouton ajout et retrait d'images selon les divs visibles
 * @param {HTMLElement} btnAjout
 * @param {HTMLElement} btnRetrait
 * @param {NodeList} divs
 * @returns {void}
 */

function majBoutons(btnAjout, btnRetrait, divs) {
    const visible = compterImges(divs);
    btnAjout.disabled = visible >= 3;
    btnRetrait.disabled = visible <= 1;
}

/**
 * Initialise l'image dans le fieldset
 * @param {HTLMFieldSetElement} fieldset
 * @returns {void}
 */

function initImagesfieldset (fieldset) {
    const divs = getImages(fieldset);

    for (let i = 1; i < divs.length; i++) {
        const url = divs[i].querySelector("input");

        if (url && url.value.trim() === "") {
            masqueImages(divs[i]);
        }
    }

    const btnAjout = document.createElement("button");
    btnAjout.textContent = "Ajouter une image";
    btnAjout.type = "button";

    const btnRetrait = document.createElement("button");
    btnRetrait.textContent = "Retirer une image";
    btnRetrait.type = "button";

    fieldset.after(btnAjout, btnRetrait);
    majBoutons(btnAjout, btnRetrait, divs);

    btnAjout.addEventListener("click", () => {
        const next = [...divs].find((dive) => dive.hidden);
        if (next) {
            afficherImage(next);
            majBoutons(btnAjout, btnRetrait, divs);
        }
    });

    btnRetrait.addEventListener("click", () => {
        const visibles = [...divs].filter((div) => !div.hidden);
        const last = visibles.at(-1);
        if (last) {
            masqueImages(last);
            majBoutons(btnAjout, btnRetrait, divs);
        }
    });
}

const fieldset = [...document.querySelectorAll("fieldset")]
    .find((fieldset) => fieldset.querySelector(".shop-form__image"));

if (fieldset) {
    initImagesfieldset(fieldset);
}

// Aperçu d'image (Mohamed Billel Bousserouel)

/**
 * Cette fonction ajoute un aperçu d'image sous le champ URL.
 * L'aperçu s'affiche seulement si image.decode() réussit.
 * @param {HTMLInputElement} urlInput
 * @returns {void}
 */
function addImagePreview(urlInput) {
    const preview = document.createElement("img");
    preview.alt = "Aperçu de l'image";
    preview.classList.add("shop-form__preview");
    preview.hidden = true;
    urlInput.after(preview);

    urlInput.addEventListener("input", async () => {
        const url = urlInput.value;
        if (!url) {
            preview.hidden = true;
            return;
        }
        const image = new Image();
        image.src = url;
        try {
            await image.decode();
            preview.src = url;
            preview.hidden = false;
        } catch {
            preview.hidden = true;
        }
    });
}

for (const input of document.querySelectorAll("#image1_url, #image2_url, #image3_url")) {
    addImagePreview(input);
}

// ****************FIN BOUSSEROUEL MOHAMED BILLEL *********************************