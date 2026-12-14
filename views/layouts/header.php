<!DOCTYPE html>
<html lang="fr-CA">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ title }} - Cone</title>

    <link rel="icon" href="data:,">

    <link rel="stylesheet" href="{{ asset }}/css/style.css">
    <script type="module" src="{{ asset }}/js/nav.js"></script>
</head>
<body>
<header class="header">
    <nav class="nav">
        <a href="{{ base }}/" class="nav-logo brand-logo">Cone</a>

        <input type="checkbox" id="nav-toggle" class="nav-toggle"
               aria-label="Menu de navigation">

        <label for="nav-toggle" class="nav-toggle__label">
            <span aria-hidden="true">&#x2630;</span>
        </label>

        <ul class="nav-list">
            {% if guest %}
            <li class="nav-list__item">
                <a href="{{ base }}/login" class="nav-list__link">Se connecter</a>
            </li>

            <li class="nav-list__item">
                <a href="{{ base }}/register" class="nav-list__link">Créer un compte</a>
            </li>
            {% else %}
            <li class="nav-list__item">
                <a href="{{ base }}/shops/favorites" class="nav-list__link">Mes favoris</a>
            </li>

            {% if session.user_role == 'customer' %}
            <li class="nav-list__item">
                <a href="{{ base }}/orders" class="nav-list__link">Mes commandes</a>
            </li>
            {% endif %}

            {% if session.user_role == 'owner' %}
            <li class="nav-list__item">
                <a href="{{ base }}/shops/create" class="nav-list__link">Ajouter une crèmerie</a>
            </li>

            <li class="nav-list__item">
                <a href="{{ base }}/shops/owned" class="nav-list__link">Mes crèmeries</a>
            </li>
            {% endif %}

            <li class="nav-list__item">
                <a href="{{ base }}/user" class="nav-list__link">Compte</a>
            </li>

            <li class="nav-list__item">
                <form method="post" action="{{ base }}/logout" class="nav-list__form">
                    <input type="hidden" name="csrf_token" value="{{ csrf_token }}">
                    <button type="submit" class="nav-list__link nav-logout-button">Se déconnecter</button>
                </form>
            </li>
            {% endif %}
        </ul>
    </nav>
</header>

<main>
