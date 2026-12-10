{{ include('layouts/header.php', {title: 'Mes favoris'}) }}

<h1 class="owned-shops__title">Mes favoris</h1>

{% if shops %}

{{ include('partials/shop_list.php', {owned: false}) }}

{% else %}

<p class="shop-list__empty">
    Vous n'avez aucune crèmerie dans vos favoris.
</p>

{% endif %}

{{ include('layouts/footer.php') }}
