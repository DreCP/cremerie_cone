{{ include('layouts/header.php', {'title': 'Supprimer le compte'}) }}

<h1>Supprimer le compte</h1>

<form class="shop-form shops-page__content"
      method="post"
      action="{{base}}/account/delete">

  <p>
    Cette action supprimera définitivement votre compte
    ainsi que vos informations personnelles.
  </p>

  <p>Cette action est irréversible.</p>

  {% if errors.message is defined %}
    <p class="shop-form__error">
      {{errors.message}}
    </p>
  {% endif %}

  <div class="shop-form__field">

    <label class="shop-form__label" for="password">
      Confirmer votre mot de passe
    </label>

    <input class="shop-form__input"
            type="password"
            id="password"
            name="password"
            autocomplete="current-password"
            required>

    {% if errors.password is defined %}
      <p class="shop-form__error">
        {{errors.password}}
      </p>
    {% endif %}

  </div>

  <button class="button-red" type="submit">
    Supprimer le compte
  </button>

  <a href="{{base}}/account/edit">Annuler</a>

</form>

{{ include('layouts/footer.php') }}