{{ include('layouts/header.php', {'title': 'Créer un compte'}) }}

<script type="module" src="{{ asset }}/js/password.js"></script>

<div class="auth-page grid">

    <form class="auth-page__card" method="post" action="{{ BASE }}/user/create">
        <input type="hidden" name="csrf_token" value="{{ csrf_token }}">

        <h1 class="auth-page__title">Créer un compte</h1>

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
            <label class="site-form-label" for="first_name">
                Prénom
            </label>
            <input class="site-form-input"
                   type="text"
                   id="first_name"
                   name="first_name"
                   value="{{ user.first_name }}"
                   required>
        </div>

        <div class="site-form-field">
            <label class="site-form-label" for="last_name">
                Nom
            </label>
            <input class="site-form-input"
                   type="text"
                   id="last_name"
                   name="last_name"
                   value="{{ user.last_name }}"
                   required>
        </div>

        <div class="site-form-field">
            <label class="site-form-label" for="email">
                Courriel
            </label>
            <input class="site-form-input"
                   type="email"
                   id="email"
                   name="email"
                   value="{{ user.email }}"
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
                       aria-describedby="password-hint"
                       required>
            </password-toggle>

            <p class="auth-page__hint"
               id="password-hint"
               aria-live="polite">
                Le mot de passe doit contenir entre 8 et 20 caractères.
            </p>
        </div>

        <button type="submit" class="site-button auth-page__button">
            Créer un compte
        </button>

        <p class="auth-page__text">
            Vous avez déjà un compte ?
            <a class="auth-page__link" href="{{ BASE }}/login">
                Se connecter
            </a>
        </p>

    </form>

</div>

{{ include('layouts/footer.php') }}
