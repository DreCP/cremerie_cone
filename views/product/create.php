{{ include('layouts/header.php', {'title': 'Ajouter un produit'}) }}

<h1>Ajouter un produit</h1>

<form class="shop-form shops-page__content"
      method="post"
      action="{{base}}/products/create?id={{shop.id}}">

  <h2>{{shop.name}}</h2>

  {% if errors is defined %}

    <div class="shop-form__error shop-form__error--summary">

      <ul>

        {% for error in errors %}
          <li>{{error}}</li>
        {% endfor %}

      </ul>

    </div>

  {% endif %}

  <div class="shop-form__field">

    <label for="name">Nom du produit</label>

    <input class="shop-form__input"
           type="text"
           name="name"
           id="name"
           value="{{product.name}}"
           required>

  </div>

  <div class="shop-form__field">

    <label for="price">Prix ($)</label>

    <input class="shop-form__input"
           type="number"
           name="price"
           id="price"
           min="0"
           max="999999.99"
           step="0.01"
           value="{{product.price}}"
           required>

  </div>

  <div class="shop-form__actions">

    <button class="button-red" type="submit">
        Ajouter le produit
    </button>

    <a class="button-cancel" href="{{base}}/shops/show?id={{shop.id}}">
        Annuler
    </a>

  </div>

</form>

{{ include('layouts/footer.php') }}