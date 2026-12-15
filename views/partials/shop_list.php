{% if shops %}
<p class="shop-list__count">
    {{ shops|length }} crèmerie(s) trouvée(s)
</p>

<div class="shop-list">
    {% for shop in shops %}
    <div class="shop-card">
        <article class="shop-card__body">

            {% if favorites|default(false) %}

            <div class="shop-card__favorite">

                <form
                      method="post"
                      action="{{ base }}/shops/{{ shop.id }}/favorites/delete">

                    <input type="hidden" name="csrf_token" value="{{ csrf_token }}">

                    <input type="hidden" name="from_favorites" value="1">

                    <button class="site-button" type="submit">
                        Retirer des favoris
                    </button>

                </form>

            </div>

            {% endif %}

            {% if shop.images %}
            {% set image = shop.images|first %}

            <figure class="shop-card__figure">
                <a class="shop-card__link" href="{{ base }}/shops/{{ shop.id }}">
                    <img class="shop-card__image"
                         src="{{ image.image_url }}"
                         alt="{{ shop.name }}"
                         loading="lazy">
                </a>
            </figure>
            {% endif %}

            <h2 class="shop-card__title">
                <a class="shop-card__link" href="{{ base }}/shops/{{ shop.id }}">
                    {{ shop.name }}
                </a>
            </h2>

            <p>{{ shop.address }}</p>

            {% if shop.average_rating %}
            <p class="shop-card__rating">
                Note moyenne : {{ shop.average_rating|number_format(1) }}/5
            </p>
            {% endif %}

            {% if shop.description %}
            <p class="shop-card__description">
                {{ shop.description }}
            </p>
            {% endif %}

            {% if shop.categories %}
            <ul class="shop-card__tags">
                {% for category in shop.categories %}
                <li class="shop-card__tag{% if category.id in form.categories|default([]) %} shop-card__tag--active{% endif %}">
                    {{ category.name }}
                </li>
                {% endfor %}
            </ul>
            {% endif %}

            {% if owned|default(false) %}

            <div class="shop-card__actions">

                <a class="site-button"
                   href="{{ base }}/shops/edit/{{ shop.id }}">
                    Modifier
                </a>

                <form method="post"
                      action="{{ base }}/shops/delete/{{ shop.id }}"
                      onsubmit="return confirm('Voulez-vous vraiment supprimer cette crèmerie ?');">

                    <input type="hidden" name="csrf_token" value="{{ csrf_token }}">

                    <button class="site-button" type="submit">
                        Supprimer
                    </button>

                </form>

            </div>

            {% endif %}
        </article>
    </div>
    {% endfor %}
</div>

{% else %}
<p class="shop-list__empty">
    Aucune crèmerie trouvée.
</p>
{% endif %}
