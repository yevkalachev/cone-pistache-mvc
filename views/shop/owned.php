{{ include('layouts/header.php', {title: 'Mes crèmeries'}) }}

<h1 class="owned-shops__title">Mes crèmeries</h1>

{{ include('partials/shop_list.php', {owned: true}) }}

{{ include('layouts/footer.php') }}
