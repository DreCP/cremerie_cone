{{ include('layouts/header.php', {'title': shop.name}) }}

<script src="{{asset}}/js/cart-add.js" defer></script>
<script src="{{asset}}/js/delete-produit.js" defer></script>
<script type="module" src="{{asset}}/js/favorite.js"></script>
<script type="module" src="{{asset}}/js/reviews.js"></script>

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

              <form class="cart-add-form"
                    method="post"
                    action="{{base}}/cart/add">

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

<section id="reviews" class="shops-page shops-page__content">

  <h2>Avis des clients</h2>

  {% if reviews %}

    <p class="reviews-average">
        Note moyenne :
        <strong>
            {{reviewAverage|number_format(1, '.', ' ')}} / 5
        </strong>
        ({{reviews|length}} avis)
    </p>

    <ul class="reviews-list">

      {% for review in reviews %}

      <li class="review-card">

        <header>

          <div class="review-card__identity">

            <p class="review-card__author">
                {{review.first_name}} {{review.last_name|first}}.
            </p>

            <p class="review-card__rating">

              <span role="img" aria-label="{{review.rating}} sur 5">

                {% for i in 1..5 %}

                  <span class="review-star
                      {% if i <= review.rating %}
                          review-star--filled
                      {% endif %}"
                      aria-hidden="true">
                  </span>

                {% endfor %}

              </span>

            </p>

          </div>

          <time datetime="{{review.created_at|date('Y-m-d')}}">
              {{review.created_at|date('d/m/Y')}}
          </time>

        </header>

        <div class="review-card__body">

          <p class="review-card__comment">{{review.comment}}</p>

          {% if not guest and session.user_id == review.user_id %}

            <form class="review-delete-form"
                  method="post"
                  action="{{base}}/reviews/delete">

              <input type="hidden"
                    name="shop_id"
                    value="{{shop.id}}">

              <button class="shop-products__delete" type="submit">
                  Effacer mon avis
              </button>

            </form>

          {% endif %}

        </div>

      </li>

      {% endfor %}

    </ul>

  {% else %}

    <p>Aucun avis pour le moment.</p>

  {% endif %}

  {% if reviewError %}
    <p class="shop-form__error">{{reviewError}}</p>
  {% endif %}

  {% if not guest
      and (session.user_privilege == 'client'
      or session.user_privilege == 'proprietaire')
      and session.user_id != shop.owner_id %}

    {% if not hasReviewed %}

      <form class="review-form"
            method="post"
            action="{{base}}/reviews">

        <h3>Laisser un avis</h3>

        <input type="hidden"
              name="shop_id"
              value="{{shop.id}}">

        <div class="shop-form__field">

            <label for="rating">Note</label>

            <select class="shop-form__input"
                    id="rating"
                    name="rating"
                    required>

                <option value="">Choisir une note</option>

                {% for i in 1..5 %}
                    <option value="{{i}}">{{i}} / 5</option>
                {% endfor %}

            </select>

        </div>

        <div class="shop-form__field">

          <label for="comment">Commentaire</label>

          <textarea class="shop-form__input"
                    id="comment"
                    name="comment"
                    rows="4"
                    maxlength="500"
                    required></textarea>

        </div>

        <button class="button-red" type="submit">
          Publier mon avis
        </button>

      </form>

    {% else %}

      <p>Vous avez déjà publié un avis pour cette crèmerie.</p>

    {% endif %}

  {% endif %}

</section>

{% if not guest
  and session.user_privilege == 'proprietaire'
  and session.user_id == shop.owner_id %}

  <div class="shops-page shop-management">

    <a class="button-blue"
       href="{{base}}/shops/edit?id={{shop.id}}">
      Modifier la crèmerie
    </a>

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

<p id="cart-message" class="cart-message" role="status"></p>

{{ include('layouts/footer.php') }}