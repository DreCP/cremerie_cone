{{ include('layouts/header.php', {'title': 'Modifier le mot de passe'}) }}

<h1>Modifier le mot de passe</h1>

<form class="shop-form shops-page__content"
      method="post"
      action="{{base}}/account/password">

  {% if errors is defined %}

    <p class="shop-form__error shop-form__error--summary">
      Le formulaire contient des erreurs.
    </p>

    {% if errors.update is defined %}
      <p class="shop-form__error">{{errors.update}}</p>
    {% endif %}

  {% endif %}

  <div class="shop-form__field">

    <label class="shop-form__label" for="old_password">
      Mot de passe actuel
    </label>

    <input class="shop-form__input"
            type="password"
            id="old_password"
            name="old_password"
            autocomplete="current-password"
            required>

    {% if errors.old_password is defined %}
      <p class="shop-form__error">
        {{errors.old_password}}
      </p>
    {% endif %}

  </div>

  <div class="shop-form__field">

    <label class="shop-form__label" for="new_password">
      Nouveau mot de passe
      <span>
        (8 à 20 caractères, une majuscule et un chiffre)
      </span>
    </label>

    <input class="shop-form__input"
            type="password"
            id="new_password"
            name="new_password"
            autocomplete="new-password"
            minlength="8"
            maxlength="20"
            required>

    {% if errors.new_password is defined %}
      <p class="shop-form__error">
        {{errors.new_password}}
      </p>
    {% endif %}

  </div>

  <div class="shop-form__field">

    <label class="shop-form__label" for="password_confirmation">
      Confirmer le nouveau mot de passe
    </label>

    <input class="shop-form__input"
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            autocomplete="new-password"
            required>

    {% if errors.password_confirmation is defined %}
      <p class="shop-form__error">
        {{errors.password_confirmation}}
      </p>
    {% endif %}

  </div>

  <div class="shop-form__actions">

    <button class="button-blue" type="submit">
      Modifier le mot de passe
    </button>

    <a class="button-cancel" href="{{base}}/account/edit">
      Annuler
    </a>

  </div>

</form>

{{ include('layouts/footer.php') }}