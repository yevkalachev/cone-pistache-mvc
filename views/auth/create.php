{{ include('layouts/header.php', {'title': 'Se connecter'}) }}

<script type="module" src="{{ asset }}/js/password.js"></script>

<div class="auth-page grid">

    <form class="auth-page__card" method="post">
        <input type="hidden" name="csrf_token" value="{{ csrf_token }}">

        <h1 class="auth-page__title">Se connecter</h1>

        {% if errors is defined %}
        <div class="site-form-errors">
            <ul>
                {% for error in errors %}
                <li>{{ error }}</li>
                {% endfor %}
            </ul>
        </div>
        {% endif %}

        <div class="site-form-field">
            <label class="site-form-label" for="email">
                Courriel
            </label>
            <input class="site-form-input"
                   type="email"
                   id="email"
                   name="username"
                   value="{{ user.username }}"
                   required>
        </div>

        <div class="site-form-field">
            <label class="site-form-label" for="password">
                Mot de passe
            </label>

            <password-toggle>
                <input class="site-form-input"
                       type="password"
                       id="password"
                       name="password"
                       required>
            </password-toggle>
        </div>

        <button type="submit" class="site-button auth-page__button">
            Se connecter
        </button>

        <p class="auth-page__text">
            Vous n'avez pas de compte ?
            <a class="auth-page__link" href="{{ BASE }}/register">
                Créer un compte
            </a>
        </p>

    </form>

</div>

{{ include('layouts/footer.php') }}
