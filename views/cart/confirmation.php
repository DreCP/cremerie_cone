{{ include('layouts/header.php', {'title': 'Confirmation de commande'}) }}

<section class="order-confirmation">

  <div class="order-confirmation__icon" aria-hidden="true"></div>

  {% if orders|length == 1 %}

    <h1>Merci pour votre commande !</h1>

    <p>Votre commande a été confirmée avec succès.</p>

  {% else %}

    <h1>Merci pour vos commandes !</h1>

    <p>Vos commandes ont été confirmées avec succès.</p>

  {% endif %}

  {% for number in orders %}

    <p class="order-confirmation__number">
      Nº de commande : {{number}}
    </p>

  {% endfor %}

  <p>
    Vous pouvez consulter tous les détails dans la section
    <a class="order-confirmation__link"
       href="{{base}}/account/orders">Mes commandes</a>.
  </p>

  <div class="order-confirmation__actions">

    <a class="button-blue" href="{{base}}/">
      Retour à l'accueil
    </a>

  </div>

</section>

{{ include('layouts/footer.php') }}