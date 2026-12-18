// Villes selon la province, format JSON (Mohamed Billel Bousserouel)

function main() {
    const provinceSelect = document.querySelector("#province_id");
    const citySelect = document.querySelector("#city_id");
    const cityOptions = Array.from(citySelect.options).slice(1);

    provinceSelect.addEventListener("change", () => {
        showCities(provinceSelect.value, citySelect, cityOptions);
    });

    showCities(provinceSelect.value, citySelect, cityOptions, citySelect.value);
}

main();

/**
 * Affiche seulement les villes de la province choisie.
 *
 * @param {string} provinceID
 * @param {HTMLSelectElement} citySelect
 * @param {Array<HTMLOptionElement>} cityOptions
 * @param {string} [selectedCityID=""]
 * @returns {Promise<void>}
 */
async function showCities(provinceID, citySelect, cityOptions, selectedCityID = "") {
    citySelect.replaceChildren(citySelect.options[0]);
    if (provinceID === "") {
        // Sur l'accueil, « Toutes les provinces » affiche toutes les villes
        if (citySelect.dataset.allCities !== undefined) {
            citySelect.append(...cityOptions);
            citySelect.value = selectedCityID;
        }
        return;
    }

    try {
        const cityIDs = await getCityIDs(provinceID);
        citySelect.append(...cityOptions.filter((option) => cityIDs.includes(Number(option.value))));
        citySelect.value = selectedCityID;
    } catch (error) {
        citySelect.append(...cityOptions);
        console.error(error);
    }
}

/**
 * Demande au serveur les identifiants des villes d'une province.
 *
 * @param {string} provinceID
 * @returns {Promise<Array<number>>}
 * @throws {Error}
 */
async function getCityIDs(provinceID) {
    const response = await fetch(new URL("/api/cities", window.location.origin), {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ province_id: provinceID }),
    });
    if (!response.ok) {
        throw new Error(`HTTP error: ${response.status}`);
    }
    return (await response.json()).city_ids;
}

/*** FIN BOUSSEROUEL MOHAMED BILLEL. /*** */