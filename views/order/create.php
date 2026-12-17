{{ include('layouts/header.php', {title: 'Passer une commande'}) }}

<h1>Passer une commande</h1>

<section class="order-detail">

    <h2 class="order-detail__title">
        {{ shop.name }}
    </h2>

    <p>Client : {{ session.user_name }}</p>

    {% if error %}

    <div class="order-create__error" role="alert">
        {{ error }}
    </div>

    {% endif %}

    {% if products %}

    <h3 class="order-detail__subtitle">
        Choisissez vos produits
    </h3>

    <form class="order-create"
          method="post"
          action="{{ base }}/shops/{{ shop.id }}/order">

        <input type="hidden"
               name="csrf_token"
               value="{{ csrf_token }}">

        <div class="order-detail__table-wrapper">

            <table class="order-detail__table">

                <thead>
                <tr>
                    <th scope="col">Produit</th>
                    <th scope="col">Description</th>
                    <th scope="col">Prix unitaire</th>
                    <th scope="col">Quantité</th>

                    <th scope="col"
                        class="order-create__subtotal-heading"
                        hidden>
                        Sous-total
                    </th>
                </tr>
                </thead>

                <tbody>

                {% for product in products %}

                <tr>
                    <td>{{ product.nom }}</td>

                    <td>{{ product.description }}</td>

                    <td>
                        {{ product.prix|number_format(2, ',', ' ') }} $
                    </td>

                    <td>
                        <input
                                class="site-form-input order-create__quantity"
                                type="number"
                                name="quantities[{{ product.id }}]"
                                data-price-cents="{{ (product.prix * 100)|round }}"
                                aria-label="Quantité de {{ product.nom }}"
                                min="0"
                                max="10"
                                step="1"
                                value="{{ quantities[product.id]|default(0) }}"
                                required>
                    </td>

                    <td class="order-create__subtotal" hidden>
                        0,00 $
                    </td>
                </tr>

                {% endfor %}

                </tbody>

            </table>

        </div>

        <p class="order-detail__total order-create__total"
           aria-live="polite"
           hidden>
            Total : <span>0,00 $</span>
        </p>

        <div class="order-create__actions">

            <a class="site-button"
               href="{{ base }}/shops/{{ shop.id }}">
                Annuler
            </a>

            <button class="site-button"
                    type="submit">
                Confirmer la commande
            </button>

        </div>

    </form>

    {% else %}

    <p>Aucun produit disponible pour le moment.</p>

    <a class="site-button"
       href="{{ base }}/shops/{{ shop.id }}">
        Retour à la crèmerie
    </a>

    {% endif %}

</section>

<script type="module" src="{{ asset }}/js/order.js"></script>

{{ include('layouts/footer.php') }}
