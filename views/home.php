{{include('layouts/header.php', {title: 'Crèmeries'})}}

<script type="module" src="{{ asset }}/js/search-history.js"></script>
<script type="module" src="{{ asset }}/js/live-search.js"></script>

<h1>Crèmeries</h1>

<live-search endpoint="{{ base }}/api/stores">
    <form class="grid" method="get" action="{{ base }}/" role="search">
        <div class="filter-form__container">
            <div class="filter-form__row">
                <div class="filter-form__field">
                    <label for="search">Rechercher</label>
                    <input
                            type="search"
                            id="search"
                            name="search"
                            value="{{ form.search }}"
                            placeholder="Rechercher une crèmerie"
                            autocomplete="off"
                    >
                </div>

                <div class="filter-form__field">
                    <label for="city">Ville</label>
                    <select id="city" name="city_id">
                        <option value="">Toutes les villes</option>

                        {% for city in cities %}
                        <option value="{{ city.id }}"
                                {% if form.city_id == city.id %}selected{% endif %}>
                            {{ city.name }}
                        </option>
                        {% endfor %}
                    </select>
                </div>

                <div class="filter-form__field">
                    <label for="sort">Trier par</label>
                    <select id="sort" name="sort">
                        <option value="name"
                                {% if form.sort == 'name' %}selected{% endif %}>
                        Nom (A à Z)
                        </option>

                        <option value="rating"
                                {% if form.sort == 'rating' %}selected{% endif %}>
                        Note (plus élevée d'abord)
                        </option>

                        <option value="newest"
                                {% if form.sort == 'newest' %}selected{% endif %}>
                        Date d'ajout (plus récente d'abord)
                        </option>
                    </select>
                </div>
            </div>

            <search-history
                    class="filter-form__history"
                    for="search"
                    storage-key="searchHistory"
                    max="5"
                    label="Historique"
                    hidden
            ></search-history>

            <fieldset class="filter-form__fieldset">
                <legend>Sortes de glaces</legend>

                {% for category in categories %}
                <div class="filter-form__category">
                    <input
                            type="checkbox"
                            id="category-{{ category.id }}"
                            name="categories[]"
                            value="{{ category.id }}"
                            {% if category.id in form.categories|default([]) %}checked{% endif %}
                    >
                    <label for="category-{{ category.id }}">
                        {{ category.name }}
                    </label>
                </div>
                {% endfor %}
            </fieldset>
        </div>

        <div class="filter-form__actions">
            <button type="submit">Appliquer</button>
            <a href="{{ base }}/">Effacer</a>
        </div>
    </form>

    {{include('partials/shop_list.php')}}

</live-search>

{{include('layouts/footer.php')}}
