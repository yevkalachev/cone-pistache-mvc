{{ include('layouts/header.php', {title: shop.name}) }}
<script type="module" src="{{ asset }}/js/favorite.js"></script>

<div class="shop-detail">
    <article class="shop-detail__body grid">

        <header class="shop-detail__header">
            <h1 class="shop-detail__title">
                {{ shop.name }}
            </h1>

            {% if not guest %}

            <favorite-toggle {% if isFavorite %}favorite{% endif %}>

                <form class="favorite-form shop-detail__favorite"
                      method="post"
                      action="{{ base }}/shops/{{ shop.id }}/favorites{% if isFavorite %}/delete{% endif %}">
                    <input type="hidden" name="csrf_token" value="{{ csrf_token }}">

                    <button class="site-button shop-detail__button"
                            type="submit">

                        {% if isFavorite %}
                        Retirer des favoris
                        {% else %}
                        Ajouter aux favoris
                        {% endif %}

                    </button>

                </form>

            </favorite-toggle>

            {% endif %}

        </header>

        <section class="shop-detail__section shop-detail__section--address">
            <h2 class="shop-detail__heading">Adresse</h2>

            <p>
                {{ shop.address }}<br>
                {{ shop.city }}, {{ shop.province }}
            </p>
        </section>

        {% if images %}
        <section class="shop-detail__section shop-detail__section--photos">
            <h2 class="shop-detail__heading">Photos</h2>

            <ul class="shop-photos">
                {% for image in images %}
                <li>
                    <figure class="shop-detail__figure">
                        <img
                                class="shop-detail__image"
                                src="{{ image.image_url }}"
                                alt="{{ shop.name }}"
                                loading="lazy"
                        >
                        <figcaption class="shop-detail__caption">
                            {{ shop.name }}
                        </figcaption>
                    </figure>
                </li>
                {% endfor %}
            </ul>
        </section>
        {% endif %}

        {% if shop.description %}
        <section class="shop-detail__section shop-detail__section--description">
            <h2 class="shop-detail__heading">Description</h2>

            <p class="shop-detail__description">
                {{ shop.description }}
            </p>
        </section>
        {% endif %}

        <section class="shop-detail__section shop-detail__section--products">

            <h2 class="shop-detail__heading">Nos produits</h2>

            {% if products %}

            <ul class="product-list">

                {% for product in products %}

                <li class="product-list__item">

                    <h3 class="product-list__name">
                        {{ product.nom }}
                    </h3>

                    <p class="product-list__description">
                        {{ product.description }}
                    </p>

                    <p class="product-list__price">
                        {{ product.prix|number_format(2, ',', ' ') }} $
                    </p>

                </li>

                {% endfor %}

            </ul>

            <div class="shop-detail__order">

                {% if guest %}

                <a class="site-button"
                   href="{{ base }}/login">
                    Se connecter pour commander
                </a>

                {% elseif session.user_role == 'customer' %}

                <a class="site-button"
                   href="{{ base }}/shops/{{ shop.id }}/order">
                    Passer une commande
                </a>

                {% endif %}

            </div>

            {% else %}

            <p>Aucun produit disponible pour le moment.</p>

            {% endif %}

        </section>

    </article>
</div>

<section class="review-list grid">

    <h2 class="review-list__title">Avis</h2>

    {% if reviews %}

    <p class="review-list__average">
        Note moyenne : {{ shop.average_rating|number_format(1) }}/5
    </p>

    <ol class="review-list__items">

        {% for review in reviews %}
        <li class="review-list__item">
            <article class="review-card">

                <header class="review-card__header">

                    <p class="review-card__author">
                        {{ review.first_name }} {{ review.last_name }}
                    </p>

                    <p class="review-card__rating">
                        {{ review.rating }}/5
                    </p>

                    <time
                            class="review-card__date"
                            datetime="{{ review.created_at|date('Y-m-d') }}"
                    >
                        {{ review.created_at|date('d/m/Y') }}
                    </time>

                </header>

                <p class="review-card__text">
                    {{ review.comment }}
                </p>

            </article>
        </li>
        {% endfor %}

    </ol>

    {% else %}

    <p class="review-list__empty">
        Aucun avis pour le moment.
    </p>

    {% endif %}

</section>

{{ include('layouts/footer.php') }}
