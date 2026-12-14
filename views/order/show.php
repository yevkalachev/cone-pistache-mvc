{{ include('layouts/header.php', {title: 'Détails de la commande'}) }}

<h1>Détails de la commande</h1>

<div class="order-detail">

    <h2 class="order-detail__title">
        Commande {{ order.order_number }}
    </h2>

    <p>Crémerie : {{ order.shop_name }}</p>

    <p>Date : {{ order.created_at|date('d/m/Y') }}</p>

    <p>Statut : {{ order.status }}</p>

    <h3 class="order-detail__subtitle">Produits commandés</h3>

    {% if products %}

    <div class="order-detail__table-wrapper">

        <table class="order-detail__table">

            <thead>
            <tr>
                <th scope="col">Produit</th>
                <th scope="col">Quantité</th>
                <th scope="col">Prix unitaire</th>
                <th scope="col">Sous-total</th>
            </tr>
            </thead>

            <tbody>

            {% for product in products %}

            <tr>
                <td>{{ product.nom }}</td>
                <td>{{ product.quantite }}</td>
                <td>{{ product.prix|number_format(2, ',', ' ') }} $</td>
                <td>{{ product.subtotal|number_format(2, ',', ' ') }} $</td>
            </tr>

            {% endfor %}

            </tbody>

        </table>

    </div>

    {% else %}

    <p class="order-detail__empty">
        Aucun produit dans cette commande.
    </p>

    {% endif %}

    <p class="order-detail__total">
        Total : {{ order.total|number_format(2, ',', ' ') }} $
    </p>

    <a href="{{ base }}/orders"
       class="order-detail__back site-button">
        Retour aux commandes
    </a>

</div>

{{ include('layouts/footer.php') }}
