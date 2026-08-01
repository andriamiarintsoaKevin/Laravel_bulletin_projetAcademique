@if (count($etudiants) > 0)
    <div class="container mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fa fa-users"></i> {{ __('Résultats de la recherche') }}
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach ($etudiants as $etudiant)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>
                                <i class="fa fa-user"></i> {{ $etudiant->nom }} {{ $etudiant->prenom }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@else
    <div class="container mt-4">
        <div class="alert alert-warning text-center" role="alert">
            <i class="fa fa-exclamation-circle"></i> {{ __('Aucun résultat trouvé.') }}
        </div>
    </div>
@endif