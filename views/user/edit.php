{{ include('layouts/header.php', {'title': 'Modifier mon compte'}) }}

<h1 class="user-edit__title">Modifier mon compte</h1>

<form class="user-edit__form" method="post">
    <input type="hidden" name="csrf_token" value="{{ csrf_token }}">

    {% if errors is defined %}
    <div class="site-form-errors">
        <ul>
            {% for error in errors %}
            <li>{{ error }}</li>
            {% endfor %}
        </ul>
    </div>
    {% endif %}

    <div class="user-edit__field">
        <label class="user-edit__label" for="first_name">
            Prénom
        </label>
        <input class="user-edit__input"
               type="text"
               id="first_name"
               name="first_name"
               value="{{ user.first_name }}"
               maxlength="45"
               required>
    </div>

    <div class="user-edit__field">
        <label class="user-edit__label" for="last_name">
            Nom
        </label>
        <input class="user-edit__input"
               type="text"
               id="last_name"
               name="last_name"
               value="{{ user.last_name }}"
               maxlength="45"
               required>
    </div>

    <div class="user-edit__field">
        <label class="user-edit__label" for="email">
            Courriel
        </label>
        <input class="user-edit__input"
               type="email"
               id="email"
               name="email"
               value="{{ user.email }}"
               maxlength="90"
               required>
    </div>

    <div class="user-edit__field">
        <label class="user-edit__label" for="phone">
            Téléphone
        </label>
        <input class="user-edit__input"
               type="tel"
               id="phone"
               name="phone"
               value="{{ profile.phone }}"
               maxlength="20">
    </div>

    <div class="user-edit__field">
        <label class="user-edit__label" for="address">
            Adresse
        </label>
        <input class="user-edit__input"
               type="text"
               id="address"
               name="address"
               value="{{ profile.address }}"
               maxlength="100">
    </div>

    <div class="user-edit__field">
        <label class="user-edit__label" for="postal_code">
            Code postal
        </label>
        <input class="user-edit__input"
               type="text"
               id="postal_code"
               name="postal_code"
               value="{{ profile.postal_code }}"
               maxlength="15">
    </div>

    <div class="user-edit__field">
        <label class="user-edit__label" for="city_id">
            Ville
        </label>
        <select class="user-edit__input"
                id="city_id"
                name="city_id">

            <option value="">Sélectionner une ville</option>

            {% for city in cities %}
            <option value="{{ city.id }}"
                    {% if city.id == profile.city_id %}selected{% endif %}>
                {{ city.name }}
            </option>
            {% endfor %}

        </select>
    </div>

    <div class="user-edit__field">
        <label class="user-edit__label" for="birth_date">
            Date de naissance
        </label>
        <input class="user-edit__input"
               type="date"
               id="birth_date"
               name="birth_date"
               value="{{ profile.birth_date }}">
    </div>

    <div class="user-edit__buttons">

        <button type="submit"
                class="user-edit__submit site-button">
            Enregistrer
        </button>

        <a href="{{ BASE }}/user" class="site-button">
            Annuler
        </a>

    </div>

</form>

{{ include('layouts/footer.php') }}
