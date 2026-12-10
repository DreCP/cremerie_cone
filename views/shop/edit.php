{{ include('layouts/header.php', {'title': 'Modifier une crèmerie'}) }}

<script src="{{asset}}/js/validate-image.js" defer></script>

<h1>Modifier {{shop.name}}</h1>

<form class="shop-form shops-page__content edit-shop__form"
      method="post"
      action="{{base}}/shops/edit?id={{shop.id}}"
      enctype="multipart/form-data">

  {% if errors is defined %}
    <div class="shop-form__error shop-form__error--summary">
      <ul>
        {% for error in errors %}
          <li>{{error}}</li>
        {% endfor %}
      </ul>
    </div>
  {% endif %}

  <fieldset class="shop-form__group">

    <legend>Informations</legend>

    <div class="shop-form__field">
      <label for="name">Nom</label>

      <input class="shop-form__input"
              type="text"
              name="name"
              id="name"
              value="{{shop.name}}"
              required>
    </div>

    <div class="shop-form__field">
      <label for="description">Description</label>

      <textarea class="shop-form__input"
                name="description"
                id="description"
                rows="8">{{shop.description}}</textarea>
    </div>

    <div class="shop-form__field">
      <label for="address">Adresse</label>

      <input class="shop-form__input"
              type="text"
              name="address"
              id="address"
              value="{{shop.address}}"
              required>
    </div>

    <div class="shop-form__field">
      <label for="province_id">Province</label>

      <select class="shop-form__input"
              name="province_id"
              id="province_id"
              required>

        <option value="">Choisir une province</option>

        {% for province in provinces %}
          <option value="{{province.id}}"
            {% if province.id == shop.province_id %}selected{% endif %}>
            {{province.name}}
          </option>
        {% endfor %}

      </select>
    </div>

    <div class="shop-form__field">
      <label for="city_id">Ville</label>

      <select class="shop-form__input"
              name="city_id"
              id="city_id"
              required>

        <option value="">Choisir une ville</option>

        {% for province in provinces %}

          <optgroup label="{{province.name}}">

            {% for city in cities %}

              {% if city.province_id == province.id %}

                <option value="{{city.id}}"
                  {% if city.id == shop.city_id %}selected{% endif %}>
                  {{city.name}}
                </option>

              {% endif %}

            {% endfor %}

          </optgroup>

        {% endfor %}

      </select>
    </div>

    <div class="shop-form__field">
      <label for="postal_code">Code postal</label>

      <input class="shop-form__input"
              type="text"
              name="postal_code"
              id="postal_code"
              value="{{shop.postal_code}}"
              required>
    </div>

  </fieldset>

  <fieldset class="shop-form__group">

    <legend>Images</legend>

    {% for i in 1..3 %}

      {% set field = 'image' ~ i ~ '_url' %}

      <div class="shop-form__field">

        <label for="image{{i}}">Image {{i}}</label>

        {% if shop[field] %}

          <img class="card__image"
                src="{{asset}}/{{shop[field]}}"
                alt="Image {{i}}">

          {% if i > 1 %}

            <label for="delete_image{{i}}">
              <input type="checkbox"
                    name="delete_image{{i}}"
                    id="delete_image{{i}}"
                    value="1">
              Supprimer cette image
            </label>

          {% endif %}

        {% endif %}

        <input class="shop-form__input"
                type="file"
                name="image{{i}}"
                id="image{{i}}"
                accept="image/jpeg,image/png,image/webp">

      </div>

    {% endfor %}

    <p>Laissez les champs vides pour conserver les images actuelles.</p>

    <p>La première image est obligatoire.</p>

    <p>Formats acceptés : JPG, PNG et WEBP. Maximum 2 Mo par image.</p>

  </fieldset>

  <button class="button-blue" type="submit">
    Enregistrer les modifications
  </button>

  <a class="button-cancel" href="{{base}}/shops/owned">
    Annuler
  </a>

</form>

{{ include('layouts/footer.php') }}