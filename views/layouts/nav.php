<nav class="nav">

    <a href="{{base}}/" class="nav__logo">
        <img src="{{asset}}/images/logo/cone-logo-light.svg"
             alt="CONE" class="nav__logo-light">

        <img src="{{asset}}/images/logo/cone-logo-dark.svg"
             alt="CONE" class="nav__logo-dark">
    </a>

    <div class="nav__right">
        <div class="nav__top">
            <ul class="nav__links">

                {% if guest %}

                <li>
                    <ul class="nav__group nav__group--cta">
                        <li>
                            <a class="nav__link--cta" href="{{base}}/login">
                                Se connecter
                            </a>
                        </li>
                        <li>
                            <a class="nav__link--cta" href="{{base}}/register">
                                Créer un compte
                            </a>
                        </li>
                    </ul>
                </li>

                {% else %}

                <li>
                    <ul class="nav__group">
                      
                        <li>
                            <a class="nav__link" href="{{base}}/shops/favorites">
                                Mes favoris
                            </a>
                        </li>


                        {% if session.user_privilege == 'proprietaire' or session.user_privilege == 'admin' %}
                        <li>
                            <a class="nav__link" href="{{base}}/shops/create">
                                Ajouter une crèmerie
                            </a>
                        </li>
                        <li>
                            <a class="nav__link" href="{{base}}/shops/owned">
                                Gérer mes crèmeries
                            </a>
                        </li>
                        {% endif %}

                        <li>
                            <a class="nav__link" href="{{base}}/account">
                                Compte
                            </a>
                        </li>

                    </ul>
                </li>

                {% endif %}

            </ul>

            {% if not guest %}

            {% if session.user_privilege == 'client' or
                session.user_privilege == 'proprietaire' %}

                <a class="nav__cart"
                href="{{base}}/cart"
                aria-label="Mon panier ({{cartCount}} articles)"
                title="Mon panier">

                    <span class="nav__cart-icon"></span>

                    {% if cartCount > 0 %}

                        <span class="nav__cart-count">
                            {{cartCount}}
                        </span>

                    {% endif %}

                </a>

            {% endif %}

        <span class="nav__separator" aria-hidden="true"></span>

        <form class="nav__logout" method="post" action="{{base}}/logout">
                <button class="nav__logout-button"
                        type="submit"
                        aria-label="Se déconnecter"
                        title="Se déconnecter">

                    <img src="{{asset}}/images/icons/logout.svg" alt="">

                </button>
            </form>

            {% endif %}

        </div>
    </div>

</nav>