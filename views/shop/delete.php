{{ include('layouts/header.php', {'title': 'Supprimer la crèmerie'}) }}

<h1>Supprimer {{shop.name}}</h1>

<form class="shop-form shops-page__content"
      method="post"
      action="{{base}}/shops/delete?id={{shop.id}}">

    <p>
        Votre crèmerie et ses produits ne seront plus
        accessibles sur le site.
    </p>

    <p>
        Les informations liées aux commandes précédentes
        seront conservées.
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
        Supprimer la crèmerie
    </button>

    <a href="{{base}}/shops/show?id={{shop.id}}">
        Annuler
    </a>

</form>

{{ include('layouts/footer.php') }}