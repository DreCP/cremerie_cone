{{ include('layouts/header.php', {'title': 'Mon panier'}) }}

<script src="{{asset}}/js/cart-quantity.js" defer></script>

<h1>Mon panier</h1>

<div class="shops-page shops-page__content">

  {% if groups %}

    {% for group in groups %}

      <section class="shop-products">

        <div class="shop-products__header">
            <h2>{{group.shop.name}}</h2>
        </div>

        <ul class="shop-products__list">

          {% for item in group.items %}

            <li class="shop-products__item">

             <form class="cart-quantity"
                    method="post"
                    action="{{base}}/cart/update">

                  <input type="hidden"
                        name="product_id"
                        value="{{item.id}}">

                  <button class="cart-quantity__minus"
                          type="button"
                          aria-label="Diminuer la quantité">−</button>

                  <input class="cart-quantity__input"
                        type="number"
                        name="quantity"
                        id="quantity-{{item.id}}"
                        value="{{item.quantity}}"
                        min="1"
                        max="99"
                        aria-label="Quantité"
                        readonly>

                  <button class="cart-quantity__plus"
                          type="button"
                          aria-label="Augmenter la quantité">+</button>

              </form>

              <span class="shop-products__name">
                {{item.name}}
              </span>

              <span class="shop-products__price">
                {{item.subtotal|number_format(2, '.', ' ')}} $
              </span>

              <form method="post" action="{{base}}/cart/delete">

                <input type="hidden"
                      name="product_id"
                      value="{{item.id}}">

                <button class="cart-remove"
                        type="submit"
                        aria-label="Retirer le produit du panier"
                        title="Retirer du panier">

                  <span class="cart-remove__icon"></span>

                </button>

              </form>

            </li>

          {% endfor %}

        </ul>

        <p class="cart-subtotal">
            Sous-total :
            {{group.subtotal|number_format(2, '.', ' ')}} $
        </p>

      </section>

    {% endfor %}

    <div class="cart-summary">

      <h2>Total du panier :
          {{total|number_format(2, '.', ' ')}} $
      </h2>

      <a class="button-cancel" href="{{base}}/">
          Continuer mes achats
      </a>

    </div>

    {% else %}

      <p>Votre panier est vide.</p>

      <a class="button-cancel" href="{{base}}/">
          Continuer mes achats
      </a>

    {% endif %}

</div>

{{ include('layouts/footer.php') }}