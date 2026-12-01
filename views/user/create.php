{{ include('layouts/header.php', {'title': 'Créer un compte'}) }}

<h1>Créer un compte</h1>

<form class="shop-form" method="post" action="{{base}}/register">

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

        <legend>Informations du compte</legend>

        <div class="shop-form__field">
            <label for="role">Type de compte</label>

            <select class="shop-form__input" name="role" id="role" required>

                <option value="">Choisir un type de compte</option>

                <option value="client"
                    {% if user.role == 'client' %}selected{% endif %}>
                    Client
                </option>

                <option value="proprietaire"
                    {% if user.role == 'proprietaire' %}selected{% endif %}>
                    Propriétaire
                </option>

            </select>
        </div>

        <div class="shop-form__field">
            <label for="email">Courriel</label>

            <input class="shop-form__input"
                   type="email"
                   name="email"
                   id="email"
                   value="{{user.email}}"
                   autocomplete="email"
                   required>
        </div>

        <div class="shop-form__field">
            <label for="password">
                Mot de passe
                <span>
                    (8 à 20 caractères, une majuscule et un chiffre)
                </span>
            </label>

            <input class="shop-form__input"
                   type="password"
                   name="password"
                   id="password"
                   autocomplete="new-password"
                   minlength="8"
                   maxlength="20"
                   required>
        </div>

        <div class="shop-form__field">
            <label for="password_confirmation">
                Confirmer le mot de passe
            </label>

            <input class="shop-form__input"
                   type="password"
                   name="password_confirmation"
                   id="password_confirmation"
                   autocomplete="new-password"
                   required>
        </div>

    </fieldset>

    <fieldset class="shop-form__group">

        <legend>Informations personnelles</legend>

        <div class="shop-form__field">
            <label for="first_name">Prénom</label>

            <input class="shop-form__input"
                   type="text"
                   name="first_name"
                   id="first_name"
                   value="{{user.first_name}}"
                   required>
        </div>

        <div class="shop-form__field">
            <label for="last_name">Nom</label>

            <input class="shop-form__input"
                   type="text"
                   name="last_name"
                   id="last_name"
                   value="{{user.last_name}}"
                   required>
        </div>

        <div class="shop-form__field">
            <label for="date_of_birth">Date de naissance</label>

            <input class="shop-form__input"
                   type="date"
                   name="date_of_birth"
                   id="date_of_birth"
                   value="{{user.date_of_birth}}"
                   required>
        </div>

        <div class="shop-form__field">
            <label for="phone">Téléphone</label>

            <input class="shop-form__input"
                   type="tel"
                   name="phone"
                   id="phone"
                   value="{{user.phone}}"
                   required>
        </div>

    </fieldset>

    <fieldset class="shop-form__group">

        <legend>Adresse</legend>

        <div class="shop-form__field">
            <label for="address">Adresse</label>

            <input class="shop-form__input"
                   type="text"
                   name="address"
                   id="address"
                   value="{{user.address}}"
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
                        {% if province.id == user.province_id %}selected{% endif %}>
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
            <label for="postal_code">Code postal</label>

            <input class="shop-form__input"
                   type="text"
                   name="postal_code"
                   id="postal_code"
                   value="{{user.postal_code}}"
                   required>
        </div>

    </fieldset>

    <button class="button-red" type="submit">
        Créer mon compte
    </button>

</form>

{{ include('layouts/footer.php') }}