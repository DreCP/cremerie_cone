{{ include('layouts/header.php', {'title': 'Donner mon avis'}) }}

<div class="shops-page">

  <h1>Donner mon avis sur {{shop.name}}</h1>

  <form class="review-form" method="post" action="{{base}}/reviews">

    <input type="hidden" name="shop_id" value="{{shop.id}}">

    <div class="shop-form__field">
      <label for="rating">Note</label>

      <select class="shop-form__input" name="rating" id="rating" required>
        <option value="">Choisir une note</option>
        {% for value in 5..1 %}
          <option value="{{value}}" {% if review.rating == value %}selected{% endif %}>
            {{value}} / 5
          </option>
        {% endfor %}
      </select>

      {% if errors.rating %}
        <p class="shop-form__error">{{errors.rating}}</p>
      {% endif %}
    </div>

    <div class="shop-form__field">
      <label for="comment">Commentaire</label>

      <textarea class="shop-form__input"
                name="comment"
                id="comment"
                rows="5"
                maxlength="1000"
                required>{{review.comment}}</textarea>

      {% if errors.comment %}
        <p class="shop-form__error">{{errors.comment}}</p>
      {% endif %}
    </div>

    <button class="button-red shop-form__submit" type="submit">
      Publier mon avis
    </button>

  </form>

</div>

{{ include('layouts/footer.php') }}