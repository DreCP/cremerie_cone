{{ include('layouts/header.php', {'title': 'Supprimer la crèmerie'}) }}

<h1>Supprimer {{shop.name}}</h1>

<form class="shop-form shops-page__content"
      method="post"
      action="{{base}}/shops/delete?id={{shop.id}}">

    <div class="delete-warning">

        <h2>Attention, cette action est irréversible.</h2>

        <p>
            Votre crèmerie et ses produits ne seront plus
            accessibles sur le site.
        </p>

    </div>

    {% if errors.message is defined %}
        <p class="shop-form__error">
            {{errors.message}}
        </p>
    {% endif %}

    <div class="shop-form__field">

        <label class="shop-form__label" for="password">
            Confirmez votre mot de passe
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

    <div class="shop-form__actions">

        <button class="button-red" type="submit">
            Supprimer la crèmerie
        </button>

        <a class="button-cancel" href="{{base}}/shops/show?id={{shop.id}}">
            Annuler
        </a>

    </div>

</form>

{{ include('layouts/footer.php') }}