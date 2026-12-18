{{ include('layouts/header.php', {'title': 'Accueil'}) }}

<script type="module" src="{{asset}}/js/live-search.js"></script>
<script type="module" src="{{asset}}/js/favorite.js"></script>

<live-search class="main-grid" data-base="{{base}}" data-asset="{{asset}}">

  <h1 class="page-title">Trouver une crèmerie</h1>

  <form class="filters" role="search" method="get" action="{{base}}/">

    <!-- Recherche par nom -->
    <div class="filters__search">
      <label class="filters__search-label" for="search">Rechercher par nom</label>
      <input class="filters__search-input" type="search"
             id="search" name="search" value="{{filters.search}}">
    </div>

    <!-- Province -->
    <div>
      <label class="filters__label" for="province_id">Province</label>
      <select class="filters__select" id="province_id" name="province_id">
        <option value="">Toutes les provinces</option>
        {% for province in provinces %}
          <option value="{{province.id}}"
            {% if province.id == filters.province_id %}selected{% endif %}>
            {{province.name}}
          </option>
        {% endfor %}
      </select>
    </div>

    <!-- Ville -->
    <div>
      <label class="filters__label" for="city_id">Ville</label>
      <select class="filters__select" id="city_id" name="city_id">
        <option value="">Toutes les villes</option>
        {% for city in cities %}
          <option value="{{city.id}}"
            {% if city.id == filters.city_id %}selected{% endif %}>
            {{city.name}}
          </option>
        {% endfor %}
      </select>
    </div>

    <!-- Tri -->
    <div>
      <label class="filters__label" for="sort">Trier par</label>
      <select class="filters__select" id="sort" name="sort">
        <option value="name" {% if filters.sort == 'name' %}selected{% endif %}>Nom (A à Z)</option>
        <option value="date" {% if filters.sort == 'date' %}selected{% endif %}>Date d'ajout</option>
      </select>
    </div>

    <div class="filters__actions">
      <button class="button-red" type="submit">Appliquer</button>
      <a class="filters__clear" href="{{base}}/">Effacer</a>
    </div>

  </form>

  <section class="main-grid__shops">

    <p class="shop-count">{{shops|length}} crèmerie(s)</p>

    {% if shops %}

      <ol class="card-grid">

        {% for shop in shops %}

          <li class="card-grid__item">

            <article class="card">

              {% if shop.image_url %}

                <figure class="card__figure">

                  <a href="{{base}}/shops/show?id={{shop.id}}">

                    <img class="card__image"
                         src="{{asset}}/{{shop.image_url}}"
                         alt="{{shop.name}}"
                         loading="lazy">

                  </a>

                </figure>

              {% endif %}

              <h2 class="card__title">

                <a href="{{base}}/shops/show?id={{shop.id}}">
                  {{shop.name}}
                </a>

              </h2>

        
            {% if not guest %}

                {% set isFavorite = (shop.id * 1) in favoriteIds %}

                <favorite-toggle class="card__favorite">
                  <form method="post"
                        action="{{base}}/favorites{% if isFavorite %}/delete{% endif %}">

                    <input type="hidden" name="shop_id" value="{{shop.id}}">

                    <button class="favorite-button"
                            type="submit"
                            title="{% if isFavorite %}Retirer des favoris{% else %}Ajouter aux favoris{% endif %}"
                            aria-label="{% if isFavorite %}Retirer des favoris{% else %}Ajouter aux favoris{% endif %}">

                      <img src="{{asset}}/images/icons/heart-{% if isFavorite %}filled{% else %}outline{% endif %}.svg"
                           alt="">

                    </button>

                  </form>
                </favorite-toggle>

              {% endif %}

              <p class="card__address">
                {{shop.address}}<br>
                {{shop.city_name}}, {{shop.province_name}}
              </p>

              <p class="card__description">
                {{shop.description}}
              </p>

            </article>

          </li>

        {% endfor %}

      </ol>

    {% else %}

      <p>Aucune crèmerie ne correspond à votre recherche.</p>

    {% endif %}

  </section>

</live-search>

{{ include('layouts/footer.php') }}
