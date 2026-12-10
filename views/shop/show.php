{{ include('layouts/header.php', {'title': shop.name}) }}

<article class="shops-page shops-page__content">

  <header class="shop-header">

    <div class="shop-header__info">

      <h1>{{shop.name}}</h1>

      <section class="shop-location">

        <img src="{{asset}}/images/icons/map-pin.svg"
              alt=""
              class="shop-location__icon">

        <div>

          <h2>Adresse</h2>

          <p>
            {{shop.address}}<br>
            {{city.name}}, {{province.name}}<br>
            {{shop.postal_code}}
          </p>

        </div>

      </section>

    </div>

    <div class="shop-header__actions">

      {% if not guest %}

        <favorite-toggle>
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

      {% if not guest
          and session.user_privilege == 'proprietaire'
          and session.user_id == shop.owner_id %}

          <a class="button-blue"
            href="{{base}}/shops/edit?id={{shop.id}}">
            Modifier la crèmerie
          </a>

      {% endif %}

    </div>

  </header>

  {% if shop.description %}

    <section class="shop-description">

      <h2>Description</h2>

      <p>{{shop.description}}</p>

    </section>

  {% endif %}

  {% if images %}

    <section>

      <h2>Photos</h2>

      <ul class="shop-photos">

        {% for image in images %}

          <li>

            <figure>

              <img src="{{asset}}/{{image.image_url}}"
                    alt="{{shop.name}}"
                    loading="lazy">

            </figure>

          </li>

        {% endfor %}

      </ul>

    </section>

  {% endif %}

</article>

<script type="module" src="{{asset}}/js/favorite.js"></script>

{{ include('layouts/footer.php') }}