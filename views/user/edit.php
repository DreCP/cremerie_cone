{{ include('layouts/header.php', {'title': 'Modifier le compte'}) }}

<h1>Modifier le compte</h1>

<form class="shop-form shops-page__content"
      method="post"
      action="{{base}}/account/edit">

  {% if errors is defined %}
      <p class="shop-form__error shop-form__error--summary">
          Le formulaire contient des erreurs.
      </p>

      <ul class="shop-form__error">
          {% for error in errors %}
              <li>{{error}}</li>
          {% endfor %}
      </ul>
  {% endif %}

  <fieldset class="shop-form__group">

      <legend>Informations personnelles</legend>

      <div class="shop-form__field">
          <label class="shop-form__label" for="first_name">Prénom</label>

          <input class="shop-form__input"
                  type="text"
                  id="first_name"
                  name="first_name"
                  value="{{user.first_name}}"
                  required>
      </div>

      <div class="shop-form__field">
          <label class="shop-form__label" for="last_name">Nom</label>

          <input class="shop-form__input"
                  type="text"
                  id="last_name"
                  name="last_name"
                  value="{{user.last_name}}"
                  required>
      </div>

      <div class="shop-form__field">
          <label class="shop-form__label" for="email">Courriel</label>

          <input class="shop-form__input"
                  type="email"
                  id="email"
                  name="email"
                  value="{{user.email}}"
                  autocomplete="email"
                  required>
      </div>

      <div class="shop-form__field">
          <label class="shop-form__label" for="date_of_birth">
              Date de naissance
          </label>

          <input class="shop-form__input"
                  type="date"
                  id="date_of_birth"
                  name="date_of_birth"
                  value="{{user.date_of_birth}}"
                  required>
      </div>

      <div class="shop-form__field">
          <label class="shop-form__label" for="phone">Téléphone</label>

          <input class="shop-form__input"
                  type="tel"
                  id="phone"
                  name="phone"
                  value="{{user.phone}}"
                  required>
      </div>

  </fieldset>

  <fieldset class="shop-form__group">

    <legend>Adresse</legend>

    <div class="shop-form__field">
      <label class="shop-form__label" for="address">Adresse</label>

      <input class="shop-form__input"
              type="text"
              id="address"
              name="address"
              value="{{user.address}}"
              required>
    </div>

    <div class="shop-form__field">
      <label class="shop-form__label" for="province_id">Province</label>

      <select class="shop-form__input"
              id="province_id"
              name="province_id"
              required>

        <option value="">Choisir une province</option>

        {% for province in provinces %}

          <option value="{{province.id}}"
            {% if province.id == user.province_id %}selected{% endif %}>
            {{province.name}}
          </option>

        {% endfor %}

      </select>
    </div>

    <div class="shop-form__field">
      <label class="shop-form__label" for="city_id">Ville</label>

      <select class="shop-form__input"
              id="city_id"
              name="city_id"
              required>

        <option value="">Choisir une ville</option>

        {% for province in provinces %}

          <optgroup label="{{province.name}}">

            {% for city in cities %}

              {% if city.province_id == province.id %}

                <option value="{{city.id}}"
                  {% if city.id == user.city_id %}selected{% endif %}>
                  {{city.name}}
                </option>

              {% endif %}

            {% endfor %}

          </optgroup>

        {% endfor %}

      </select>
    </div>

    <div class="shop-form__field">
      <label class="shop-form__label" for="postal_code">
        Code postal
      </label>

      <input class="shop-form__input"
              type="text"
              id="postal_code"
              name="postal_code"
              value="{{user.postal_code}}"
              required>
    </div>

  <div class="shop-form__actions">

    <button class="button-blue" type="submit">
      Enregistrer
    </button>

    <a class="button-cancel" href="{{base}}/account">
      Annuler
    </a>

  </div>

  <ul class="account__links">

      <li>
        <a class="account__link" href="{{base}}/account/password">
          Modifier le mot de passe
        </a>
      </li>

      <li>
        <a class="account__link account__link--danger"
          href="{{base}}/account/delete">
            Supprimer le compte
        </a>
      </li>

  </ul>

</form>

{{ include('layouts/footer.php') }}