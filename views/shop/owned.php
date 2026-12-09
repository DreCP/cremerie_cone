{{ include('layouts/header.php', {'title': 'Mes crèmeries'}) }}

<div class="shops-page">

  <h1>Mes crèmeries</h1>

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

                  <img class="card__image"
                        src="{{asset}}/{{shop.image_url}}"
                        alt="{{shop.name}}">

                </figure>

              {% endif %}

              <h2 class="card__title">
                {{shop.name}}
              </h2>

              <p class="card__address">
                {{shop.address}}, {{shop.city_name}}
              </p>

              <p class="card__description">
                {{shop.description}}
              </p>

            </article>

          </li>

        {% endfor %}

      </ol>

    {% else %}

      <p>Vous n'avez aucune crèmerie.</p>

    {% endif %}

  </div>

</div>

{{ include('layouts/footer.php') }}