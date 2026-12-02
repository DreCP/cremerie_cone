{{ include('layouts/header.php', {'title': 'Se connecter'}) }}

<h1>Se connecter</h1>

<form class="shop-form" method="post" action="{{base}}/login">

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
    <label for="email">Courriel</label>

    <input class="shop-form__input"
            type="email"
            id="email"
            name="email"
            value="{{user.email}}"
            autocomplete="email"
            required>
  </div>

  <div class="shop-form__field">
    <label for="password">Mot de passe</label>

    <input class="shop-form__input"
            type="password"
            id="password"
            name="password"
            autocomplete="current-password"
            required>
  </div>

  <button class="button-red" type="submit">
    Se connecter
  </button>

  <p>
    Vous n'avez pas de compte ?
    <a href="{{base}}/register">Créer un compte</a>
  </p>

</form>

{{ include('layouts/footer.php') }}