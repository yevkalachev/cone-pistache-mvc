
{{ include('layouts/header.php', {title: 'Modifier une crèmerie'}) }}

<section class="shop-create">

    <header class="shop-create__header">
        <h1>Modifier une crèmerie</h1>
    </header>

    <form class="shop-create__form"
          method="post"
          enctype="multipart/form-data"
          action="{{ base }}/shops/edit/{{ shop.id }}">
        <input type="hidden" name="csrf_token" value="{{ csrf_token }}">

        <div class="shop-create__field">
            <label for="name" class="site-form-label">
                Nom <span aria-hidden="true">*</span>
            </label>

            <input type="text"
                   id="name"
                   class="site-form-input"
                   name="name"
                   value="{{ shop.name }}"
                   maxlength="80"
                   autocomplete="organization"
                   required>
        </div>

        <div class="shop-create__field">
            <label for="description" class="site-form-label">
                Description
            </label>

            <textarea id="description"
                      class="site-form-input"
                      name="description"
                      rows="6"
                      maxlength="2000">{{ shop.description }}</textarea>
        </div>

        <div class="shop-create__address">

            <div class="shop-create__field">
                <label for="address" class="site-form-label">
                    Adresse *
                </label>

                <input type="text"
                       id="address"
                       class="site-form-input"
                       name="address"
                       value="{{ shop.address }}"
                       maxlength="100"
                       required>
            </div>

            <div class="shop-create__field">
                <label for="province_id" class="site-form-label">
                    Province *
                </label>

                <select id="province_id"
                        class="site-form-input"
                        name="province_id"
                        required>

                    <option value="">Choisir une province</option>

                    {% for province in provinces %}
                    <option value="{{ province.id }}"
                            {% if province.name == shop.province %}selected{% endif %}>
                        {{ province.name }}
                    </option>
                    {% endfor %}

                </select>
            </div>

            <div class="shop-create__field">
                <label for="city_id" class="site-form-label">
                    Ville *
                </label>

                <select id="city_id"
                        class="site-form-input"
                        name="city_id"
                        required>

                    <option value="">Choisir une ville</option>

                    {% for city in cities %}
                    <option value="{{ city.id }}"
                            {% if city.id == shop.city_id %}selected{% endif %}>
                        {{ city.name }}
                    </option>
                    {% endfor %}

                </select>
            </div>

            <div class="shop-create__field">
                <label for="postal_code" class="site-form-label">
                    Code postal
                </label>

                <input type="text"
                       id="postal_code"
                       class="site-form-input"
                       name="postal_code"
                       value="{{ shop.postal_code }}"
                       maxlength="15">
            </div>

        </div>

        <!-- Section Images -->

        <div class="shop-create__images">

            <h2>Images</h2>

            <div class="shop-create__images-panel">

                <fieldset>

                    <legend>Images de la crèmerie</legend>

                    <div class="shop-create__field">
                        <label for="image1" class="site-form-label">
                            URL de l'image 1
                        </label>

                        <input type="text"
                               id="image1"
                               class="site-form-input"
                               name="images[]"
                               value="{{ images[0].image_url|default('') }}"
                               maxlength="255"
                               placeholder="https://exemple.com/image1.jpg">

                        <label for="file1" class="site-form-label">
                            Ou téléverser une image
                        </label>

                        <input type="file"
                               id="file1"
                               class="site-form-input"
                               name="image_files[0]"
                               accept="image/jpeg,image/png,image/webp">
                    </div>

                    <div class="shop-create__field">
                        <label for="image2" class="site-form-label">
                            URL de l'image 2
                        </label>

                        <input type="text"
                               id="image2"
                               class="site-form-input"
                               name="images[]"
                               value="{{ images[1].image_url|default('') }}"
                               maxlength="255"
                               placeholder="https://exemple.com/image2.jpg">

                        <label for="file2" class="site-form-label">
                            Ou téléverser une image
                        </label>

                        <input type="file"
                               id="file2"
                               class="site-form-input"
                               name="image_files[1]"
                               accept="image/jpeg,image/png,image/webp">
                    </div>

                    <div class="shop-create__field">
                        <label for="image3" class="site-form-label">
                            URL de l'image 3
                        </label>

                        <input type="text"
                               id="image3"
                               class="site-form-input"
                               name="images[]"
                               value="{{ images[2].image_url|default('') }}"
                               maxlength="255"
                               placeholder="https://exemple.com/image3.jpg">

                        <label for="file3" class="site-form-label">
                            Ou téléverser une image
                        </label>

                        <input type="file"
                               id="file3"
                               class="site-form-input"
                               name="image_files[2]"
                               accept="image/jpeg,image/png,image/webp">
                    </div>

                </fieldset>

                <small>
                    Ajoutez au moins une image et au maximum trois images.
                </small>

            </div>

        </div>

        <div class="shop-create__actions">

            <a class="site-button shop-create__cancel"
               href="{{ base }}/shops/owned">
                Annuler
            </a>

            <button class="site-button shop-create__submit"
                    type="submit">
                Enregistrer les modifications
            </button>

        </div>

    </form>

</section>

<script type="module" src="{{ asset }}/js/cities.js"></script>

{{ include('layouts/footer.php') }}
