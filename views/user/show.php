{{ include('layouts/header.php', {'title': 'Détails du compte'}) }}

<h1>Détails du compte</h1>

<section class="account shops-page__content">

    <dl class="account__details">

        <div class="account__row">
            <dt class="account__label">Type de compte</dt>
            <dd class="account__value">
                {% if user.role == 'client' %}
                    Client
                {% elseif user.role == 'proprietaire' %}
                    Propriétaire
                {% elseif user.role == 'admin' %}
                    Administrateur
                {% endif %}
            </dd>
        </div>

        <div class="account__row">
            <dt class="account__label">Prénom</dt>
            <dd class="account__value">{{user.first_name}}</dd>
        </div>

        <div class="account__row">
            <dt class="account__label">Nom</dt>
            <dd class="account__value">{{user.last_name}}</dd>
        </div>

        <div class="account__row">
            <dt class="account__label">Courriel</dt>
            <dd class="account__value">{{user.email}}</dd>
        </div>

        <div class="account__row">
            <dt class="account__label">Date de naissance</dt>
            <dd class="account__value">{{profile.date_of_birth}}</dd>
        </div>

        <div class="account__row">
            <dt class="account__label">Téléphone</dt>
            <dd class="account__value">{{profile.phone}}</dd>
        </div>

        <div class="account__row">
            <dt class="account__label">Adresse</dt>
            <dd class="account__value">{{profile.address}}</dd>
        </div>

        <div class="account__row">
            <dt class="account__label">Ville</dt>
            <dd class="account__value">{{city.name}}</dd>
        </div>

        <div class="account__row">
            <dt class="account__label">Province</dt>
            <dd class="account__value">{{province.name}}</dd>
        </div>

        <div class="account__row">
            <dt class="account__label">Code postal</dt>
            <dd class="account__value">{{profile.postal_code}}</dd>
        </div>

    </dl>

    <div class="account__actions">
        <a class="button-blue" href="{{base}}/account/edit">
            Modifier le compte
        </a>
    </div>

</section>

{{ include('layouts/footer.php') }}