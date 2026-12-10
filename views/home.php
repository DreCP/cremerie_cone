{{ include('layouts/header.php', {'title': 'Accueil'}) }}

<div class="shops-page">

  <h1>Crèmeries</h1>

  <div class="shops-page__content">

    {% if shops %}

      <p class="shop-count">
        {{shops|length}} crèmerie(s)
      </p>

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

      <p>Aucune crèmerie trouvée.</p>

    {% endif %}

  </div>

</div>

{{ include('layouts/footer.php') }}