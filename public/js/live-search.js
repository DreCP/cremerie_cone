/**
 * Élément personnalisé qui met à jour la liste des crèmeries
 * sans recharger la page.
 */
class LiveSearch extends HTMLElement {

  /**
   * Branche les événements du formulaire et de l'historique.
   * @returns {void}
   */
  connectedCallback() {
    this.form = this.querySelector('form[role="search"]');
    this.base = this.dataset.base || "";
    this.asset = this.dataset.asset || "/public";

    if (!this.form) {
      return;
    }

    this.form.addEventListener("submit", (event) => {
      event.preventDefault();
      this.search(true);
    });

    this.form.addEventListener("change", () => {
      this.search(true);
    });

    window.addEventListener("popstate", () => {
      this.restoreForm();
      this.search(false);
    });
  }

  /**
   * Lance la recherche avec les critères du formulaire.
   * @param {boolean} addToHistory Ajouter l'URL à l'historique du navigateur.
   * @returns {Promise<void>}
   */
  async search(addToHistory) {
    const params = new URLSearchParams(new FormData(this.form));

    try {
      const response = await fetch(`${this.base}/api/shops?${params}`);

      if (!response.ok) {
        throw new Error(`Erreur HTTP : ${response.status}`);
      }

      const data = await response.json();
      this.displayShops(data.shops, data.can_favorite);

      if (addToHistory) {
        history.pushState(null, "", `${this.base}/?${params}`);
      }
    } catch (error) {
      this.displayError();
    }
  }

  /**
   * Remplit le formulaire avec les critères de l'URL.
   * @returns {void}
   */
  restoreForm() {
    const params = new URLSearchParams(window.location.search);

    this.form.elements.search.value = params.get("search") || "";
    this.form.elements.province_id.value = params.get("province_id") || "";
    this.form.elements.city_id.value = params.get("city_id") || "";
    this.form.elements.sort.value = params.get("sort") || "name";
  }

  /**
   * Affiche les crèmeries reçues de l'API.
   * @param {Array<Object>} shops
   * @param {boolean} canFavorite Afficher le bouton favori.
   * @returns {void}
   */
  displayShops(shops, canFavorite) {
    const section = this.querySelector(".main-grid__shops");
    const count = document.createElement("p");
    count.className = "shop-count";
    count.textContent = `${shops.length} crèmerie(s)`;

    if (shops.length === 0) {
      const message = document.createElement("p");
      message.textContent = "Aucune crèmerie ne correspond à votre recherche.";
      section.replaceChildren(count, message);
      return;
    }

    const list = document.createElement("ol");
    list.className = "card-grid";

    shops.forEach((shop) => {
      list.append(this.createCard(shop, canFavorite));
    });

    section.replaceChildren(count, list);
  }

  /**
   * Affiche un message si l'API ne répond pas.
   * @returns {void}
   */
  displayError() {
    const section = this.querySelector(".main-grid__shops");
    const message = document.createElement("p");
    message.textContent = "La recherche est indisponible. Veuillez réessayer.";
    section.replaceChildren(message);
  }

  /**
   * Crée la carte d'une crèmerie, comme dans home.php.
   * @param {Object} shop
   * @param {boolean} canFavorite Afficher le bouton favori.
   * @returns {HTMLLIElement}
   */
  createCard(shop, canFavorite) {
    const item = document.createElement("li");
    item.className = "card-grid__item";

    const card = document.createElement("article");
    card.className = "card";

    const url = `${this.base}/shops/show?id=${shop.id}`;

    if (shop.image_url) {
      const figure = document.createElement("figure");
      figure.className = "card__figure";

      const imageLink = document.createElement("a");
      imageLink.href = url;

      const image = document.createElement("img");
      image.className = "card__image";
      image.src = `${this.asset}/${shop.image_url}`;
      image.alt = shop.name;
      image.loading = "lazy";

      imageLink.append(image);
      figure.append(imageLink);
      card.append(figure);
    }

    const title = document.createElement("h2");
    title.className = "card__title";

    const titleLink = document.createElement("a");
    titleLink.href = url;
    titleLink.textContent = shop.name;
    title.append(titleLink);

    const elements = [title];

    if (canFavorite) {
      elements.push(this.createFavoriteToggle(shop));
    }

    const address = document.createElement("p");
    address.className = "card__address";
    address.append(
      shop.address,
      document.createElement("br"),
      `${shop.city_name}, ${shop.province_name}`
    );

    const description = document.createElement("p");
    description.className = "card__description";
    description.textContent = shop.description;

    card.append(...elements, address, description);
    item.append(card);

    return item;
  }

  /**
   * Crée le bouton favori, comme dans home.php.
   * @param {Object} shop
   * @returns {HTMLElement}
   */
  createFavoriteToggle(shop) {
    const label = shop.is_favorite ? "Retirer des favoris" : "Ajouter aux favoris";
    const icon = shop.is_favorite ? "heart-filled" : "heart-outline";

    const toggle = document.createElement("favorite-toggle");
    toggle.className = "card__favorite";

    const form = document.createElement("form");
    form.method = "post";
    form.action = `${this.base}/favorites${shop.is_favorite ? "/delete" : ""}`;

    const input = document.createElement("input");
    input.type = "hidden";
    input.name = "shop_id";
    input.value = shop.id;

    const button = document.createElement("button");
    button.className = "favorite-button";
    button.type = "submit";
    button.title = label;
    button.setAttribute("aria-label", label);

    const image = document.createElement("img");
    image.src = `${this.asset}/images/icons/${icon}.svg`;
    image.alt = "";

    button.append(image);
    form.append(input, button);
    toggle.append(form);

    return toggle;
  }
}

customElements.define("live-search", LiveSearch);