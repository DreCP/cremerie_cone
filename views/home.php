{{include('layouts/header.php', {title: 'Accueil'})}}

    <live-search class="main-grid">

  <h1 class="page-title">Trouver une crèmerie</h1>

  <form class="filters" role="search" method="get" action="{{base}}/">

    <!-- Recherche par nom -->
    <div class="filters__search">
      <label class="filters__search-label" for="search">Rechercher par nom</label>
      <input class="filters__search-input" type="search"
             id="search" name="search" value="{{filters.search}}">
    </div>

    <!-- Province -->
    <div>
      <label class="filters__label" for="province_id">Province</label>
      <select class="filters__select" id="province_id" name="province_id">
        <option value="">Toutes les provinces</option>
        {% for province in provinces %}
          <option value="{{province.id}}"
            {% if province.id == filters.province_id %}selected{% endif %}>
            {{province.name}}
          </option>
        {% endfor %}
      </select>
    </div>

    <!-- Ville : à toi ! -->

    <!-- Tri -->
    <div>
      <label class="filters__label" for="sort">Trier par</label>
      <select class="filters__select" id="sort" name="sort">
        <option value="name" {% if filters.sort == 'name' %}selected{% endif %}>Nom (A à Z)</option>
        <option value="date" {% if filters.sort == 'date' %}selected{% endif %}>Date d'ajout</option>
      </select>
    </div>

    <div class="filters__actions">
      <button class="button-red" type="submit">Appliquer</button>
      <a class="filters__clear" href="{{base}}/">Effacer</a>
    </div>

  </form>

  <!-- Les cartes viendront ici (étape 3b) -->

</live-search>

{{include('layouts/footer.php')}}