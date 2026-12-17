{{ include('layouts/header.php', {title: 'Mes commandes'}) }}

<h1>Mes commandes</h1>

<div class="order-list">

    {% if orders %}

    {% for order in orders %}

    <article class="order-list__card">

        <h2 class="order-list__title">
            Commande {{ order.order_number }}
        </h2>

        <p>Crémerie : {{ order.shop_name }}</p>

        <p>Date : {{ order.created_at|date('d/m/Y') }}</p>

        <p>Statut : {{ order.status }}</p>

        <p class="order-list__total">
            Total : {{ order.total|number_format(2, ',', ' ') }} $
        </p>

        <div class="order-list__actions">

            <a href="{{ base }}/orders/{{ order.id }}"
               class="order-list__link site-button">
                Voir les détails
            </a>

            {% if order.status == 'En attente' %}

            <form method="post"
                  action="{{ base }}/orders/{{ order.id }}/cancel"
                  onsubmit="return confirm('Voulez-vous vraiment annuler cette commande ?');">

                <input type="hidden"
                       name="csrf_token"
                       value="{{ csrf_token }}">

                <button type="submit"
                        class="site-button site-button__danger">
                    Annuler la commande
                </button>

            </form>

            {% elseif order.status == 'Annulée' %}

            <form method="post"
                  action="{{ base }}/orders/{{ order.id }}/delete"
                  onsubmit="return confirm('Voulez-vous vraiment supprimer définitivement cette commande ?');">

                <input type="hidden"
                       name="csrf_token"
                       value="{{ csrf_token }}">

                <button type="submit"
                        class="site-button site-button__danger">
                    Supprimer la commande
                </button>

            </form>

            {% endif %}

        </div>

    </article>

    {% endfor %}

    {% else %}

    <p class="order-list__empty">
        Vous n'avez aucune commande.
    </p>

    {% endif %}

</div>

{{ include('layouts/footer.php') }}
