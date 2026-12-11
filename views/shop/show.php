{{ include('layouts/header.php', {'title': shop.name}) }}

<script src="{{asset}}/js/delete-produit.js" defer></script>
<script type="module" src="{{asset}}/js/favorite.js"></script>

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

  {% if error %}
    <p class="shop-form__error">{{error}}</p>
  {% endif %}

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

  <section class="shop-products" id="products">

    <div class="shop-products__header">

      <h2>Nos produits</h2>

      {% if not guest
          and session.user_privilege == 'proprietaire'
          and session.user_id == shop.owner_id %}

        <a class="button-blue"
            href="{{base}}/products/create?id={{shop.id}}">
          Ajouter un produit
        </a>

      {% endif %}

    </div>

    {% if products %}

      <ul class="shop-products__list">

        {% for product in products %}

        <li class="shop-products__item">

          <span class="shop-products__name">{{product.name}}</span>

          <div class="shop-products__actions">

          <span class="shop-products__price">
            {{product.price|number_format(2, ',', ' ')}} $
          </span>

          {% if not guest and
              (session.user_privilege == 'client' or
              session.user_privilege == 'proprietaire') and
              session.user_id != shop.owner_id %}

              <form method="post" action="{{base}}/cart/add">

                  <input type="hidden"
                        name="product_id"
                        value="{{product.id}}">

                  <button class="button-red" type="submit">
                      Acheter
                  </button>

              </form>
          {% endif %}

            {% if not guest
                and session.user_privilege == 'proprietaire'
                and session.user_id == shop.owner_id %}

              <form class="product-delete-form"
                    method="post"
                    action="{{base}}/products/delete?id={{product.id}}">

              <button class="shop-products__delete" type="submit">
                Supprimer
              </button>

              </form>

            {% endif %}

          </div>

        </li>

        {% endfor %}

      </ul>

    {% else %}

      <p>Aucun produit disponible pour le moment.</p>

    {% endif %}

  </section>

</article>

{% if not guest
    and session.user_privilege == 'proprietaire'
    and session.user_id == shop.owner_id %}

  <div class="shops-page shop-delete-action">

    <a class="button-red"
        href="{{base}}/shops/delete?id={{shop.id}}">
      Supprimer la crèmerie
    </a>

  </div>

{% endif %}

<dialog id="delete-modal" class="delete-modal"
        aria-labelledby="delete-title">

  <h2 id="delete-title">Supprimer le produit ?</h2>

  <p>Voulez-vous vraiment supprimer ce produit ?</p>

  <div class="delete-modal__actions">

    <button class="button-blue"
            type="button"
            id="cancel-delete"
            autofocus>
      Annuler
    </button>

    <button class="button-red"
            type="button"
            id="confirm-delete">
      Supprimer
    </button>

  </div>

</dialog>

{{ include('layouts/footer.php') }}