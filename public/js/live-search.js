/**
 * Élément personnalisé pour rechercher, filtrer et trier les crèmeries.
 */
class LiveSearch extends HTMLElement {

  /**
   * Initialise le formulaire de recherche.
   * @returns {void}
   */
  connectedCallback() {
    const form = this.querySelector('form[role="search"]');

    if (!form) {
      return;
    }

    form.addEventListener("submit", (event) => {
      this.handleSearch(event);
    });

    form.addEventListener("reset", (event) => {
      event.preventDefault();
      this.clearSearch(form);
    });

    window.addEventListener("popstate", async () => {
      this.restoreSearch();

    try {
      await this.updateResults();
    } catch (error) {
      console.error("Erreur lors de la recherche :", error);
    }
    });
  }

  /**
   * Récupère les crèmeries selon les critères de recherche.
   *
   * @param {URLSearchParams} params
   * @returns {Promise<Array>}
   */
  async getShops(params) {
    const response = await fetch(`/api/shops?${params}`);

    if (!response.ok) {
      throw new Error(`Erreur HTTP : ${response.status}`);
    }

    const data = await response.json();

    return data.shops;
  }

  /**
   * Traite la soumission du formulaire de recherche.
   *
   * @param {SubmitEvent} event
   * @returns {Promise<void>}
   */
  async handleSearch(event) {
    event.preventDefault();

    const form = event.currentTarget;
    const params = new URLSearchParams(new FormData(form));

    try {
      await this.updateResults();

      const url = `/?${params.toString()}`;
      history.pushState(null, "", url);
    } catch (error) {
      console.error("Erreur lors de la recherche :", error);
    }
  }

  /**
   * Efface les critères de recherche et actualise les résultats.
   *
   * @param {HTMLFormElement} form
   * @returns {void}
   */
  clearSearch(form) {
    form.querySelector("#search").value = "";
    form.querySelector("#city").value = "";
    form.querySelector("#sort").value = "name";

    form.querySelectorAll('input[name="categories"]').forEach((checkbox) => {
      checkbox.checked = false;
    });

    form.requestSubmit();
  }

  /**
   * Restaure les critères de recherche depuis l'URL.
   *
   * @returns {void}
   */
  restoreSearch() {
    const form = this.querySelector('form[role="search"]');
    const params = new URLSearchParams(window.location.search);

    form.querySelector("#search").value = params.get("search") || "";
    form.querySelector("#city").value = params.get("city_id") || "";
    form.querySelector("#sort").value = params.get("sort") || "name";

    form.querySelectorAll('input[name="categories"]').forEach((checkbox) => {
      checkbox.checked = params.getAll("categories").includes(checkbox.value);
    });
  }


  /**
   * Actualise les résultats selon les critères du formulaire.
   *
   * @returns {Promise<void>}
   */
  async updateResults() {
    const form = this.querySelector('form[role="search"]');
    const params = new URLSearchParams(new FormData(form));

    try {
      const shops = await this.getShops(params);
      this.displayShops(shops);
    } catch (error) {
      console.error("Erreur lors de la recherche :", error);
    }
  }

  /**
 * Creates the image section of a shop card.
 *
 * @param {Object} shop - The shop data.
 * @returns {HTMLElement} The figure element.
 */
  createShopImage(shop) {
    const figure = document.createElement("figure");
    figure.className = "card__figure";

    const link = document.createElement("a");
    link.className = "card__image-link";
    link.href = `/shops/${shop.id}`;

    const image = document.createElement("img");
    image.className = "card__image";
    image.src = shop.image.url;
    image.alt = shop.image.caption;

    link.append(image);
    figure.append(link);

    return figure;
  }

  /**
   * Creates the category list for a shop card.
   *
   * @param {Object} shop - The shop data.
   * @returns {HTMLElement} The category list.
   */
  createShopCategories(shop) {
    const categories = document.createElement("ul");
    categories.className = "card__categories";

    shop.categories.forEach((category) => {
      const item = document.createElement("li");
      item.className = "card__category";
      item.textContent = category;
      categories.append(item);
    });

    return categories;
  }

/**
 * Creates the title, rating, and address of a shop.
 *
 * @param {Object} shop - The shop data.
 * @returns {DocumentFragment} The shop information.
 */
createShopInfo(shop) {
  const info = document.createDocumentFragment();

  const title = document.createElement("h2");
  title.className = "card__title";

  const link = document.createElement("a");
  link.className = "card__title-link";
  link.href = `/shops/${shop.id}`;
  link.textContent = shop.name;

  title.append(link);
  info.append(title);

  const address = document.createElement("p");
  address.className = "card__address";
  address.textContent =
  `${shop.address.street}, ${shop.address.city}, ${shop.address.province}`;

  info.append(address);

  if (shop.average_rating) {
  const rating = document.createElement("p");
  rating.className = "card__rating";
  rating.textContent = `Note moyenne : ${shop.average_rating.toFixed(1)}/5`;
  info.append(rating);
  }

  return info;
}

/**
 * Creates a complete shop card.
 *
 * @param {Object} shop - The shop data.
 * @returns {HTMLElement} The completed shop card.
 */
createShopCard(shop) {
  const card = document.createElement("li");
  card.className = "card";

  if (shop.image) {
    card.append(this.createShopImage(shop));
  }

  card.append(this.createShopInfo(shop));
  card.append(this.createShopCategories(shop));

  return card;
}

/**
 * Displays the shops returned by the API.
 * @param {Array} shops - The shops returned by the API
 */
displayShops(shops) {
  const container = this.querySelector(".main-grid__shops");
  let list = container.querySelector(".card-grid");

  if (!list) {
    list = document.createElement("ol");
    list.className = "card-grid";
    container.append(list);
  }

  list.replaceChildren();

  const count = container.querySelector(".shop-count");
  count.textContent = `${shops.length} crèmerie(s)`;

  shops.forEach((shop) => {
    const card = this.createShopCard(shop);
    list.append(card);
  });
}

}

customElements.define("live-search", LiveSearch);
