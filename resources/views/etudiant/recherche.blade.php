<form action="/recherche" method="GET" class="d-flex align-items-center mb-4">
    <input type="text" name="search" class="form-control me-2" placeholder="{{ __('Rechercher un étudiant') }}">
    <button type="submit" class="btn btn-primary">
        <i class="fa fa-search"></i> {{ __('Rechercher') }}
    </button>
</form>