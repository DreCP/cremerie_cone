{{ include('layouts/header.php', {'title': 'Mes favoris'}) }}

<div class="shops-page">

  <h1>Mes favoris</h1>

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
                        alt="{{shop.name}}">

                  </a>

                </figure>

              {% endif %}

              <h2 class="card__title">

                <a href="{{base}}/shops/show?id={{shop.id}}">
                  {{shop.name}}
                </a>

              </h2>

              <p class="card__address">
                {{shop.address}}, {{shop.city_name}}
              </p>

              <form class="card__favorite" method="post" action="{{base}}/favorites/delete">

                <input type="hidden" name="shop_id" value="{{shop.id}}">
                <input type="hidden" name="from" value="favorites">

                <button class="favorite-button"
                        type="submit"
                        title="Retirer des favoris"
                        aria-label="Retirer {{shop.name}} des favoris">

                  <img src="{{asset}}/images/icons/heart-filled.svg" alt="">

                </button>

              </form>

            </article>

          </li>

        {% endfor %}

      </ol>

    {% else %}

      <p>Vous n'avez aucun favori pour l'instant.</p>

    {% endif %}

  </div>

</div>

{{ include('layouts/footer.php') }}