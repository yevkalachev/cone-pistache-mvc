{{ include('layouts/header.php', {'title': 'Mon compte'}) }}

<h1>Mon compte</h1>

<div class="user-detail__info">

    <p class="user-detail__label">Prénom</p>
    <p class="user-detail__value">{{ user.first_name }}</p>

    <p class="user-detail__label">Nom</p>
    <p class="user-detail__value">{{ user.last_name }}</p>

    <p class="user-detail__label">Courriel</p>
    <p class="user-detail__value">{{ user.email }}</p>

    <p class="user-detail__label">Téléphone</p>
    <p class="user-detail__value">
        {{ profile.phone|default('Non renseigné') }}
    </p>

    <p class="user-detail__label">Adresse</p>
    <p class="user-detail__value">
        {{ profile.address|default('Non renseignée') }}
    </p>

    <p class="user-detail__label">Code postal</p>
    <p class="user-detail__value">
        {{ profile.postal_code|default('Non renseigné') }}
    </p>

    <p class="user-detail__label">Ville</p>
    <p class="user-detail__value">
        {{ cityName|default('Non renseignée') }}
    </p>

    <p class="user-detail__label">Date de naissance</p>
    <p class="user-detail__value">
        {{ profile.birth_date|default('Non renseignée') }}
    </p>

    <a href="{{ base }}/user/edit"
       class="user-detail__edit site-button">
        Modifier le compte
    </a>

</div>

{{ include('layouts/footer.php') }}
