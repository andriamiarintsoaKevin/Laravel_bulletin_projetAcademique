<div class="row p-3">
    <div class="col-md-12">
        <!-- Champ Nom -->
        <div class="form-group mb-3">
            <label for="nom" class="form-label fw-bold text-secondary">
                <i class="fa fa-user"></i> {{ __('Nom') }}
            </label>
            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                value="{{ old('nom', $etudiant?->nom) }}" id="nom" placeholder="{{ __('Entrez le nom') }}">
            {!! $errors->first('nom', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

        <!-- Champ Prénom -->
        <div class="form-group mb-3">
            <label for="prenom" class="form-label fw-bold text-secondary">
                <i class="fa fa-user"></i> {{ __('Prénom') }}
            </label>
            <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                value="{{ old('prenom', $etudiant?->prenom) }}" id="prenom" placeholder="{{ __('Entrez le prénom') }}">
            {!! $errors->first('prenom', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

        <!-- Champ Classe -->
        <div class="form-group mb-3">
            <label for="classees_id" class="form-label fw-bold text-secondary">
                <i class="fa fa-school"></i> {{ __('Classe') }}
            </label>
            <select name="classees_id" id="classees_id" class="form-control">
                <option value="">{{ __('Choisir une classe') }}</option>
                @foreach ($classees as $classees)
                    <option value="{{ $classees->id }}"
                        {{ isset($etudiant) && $etudiant->classees_id == $classees->id ? 'selected' : '' }}>
                        {{ $classees->classe }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Bouton de soumission -->
    <div class="col-md-12 mt-3">
        <button type="submit" class="btn btn-success w-100">
            <i class="fa fa-save"></i> {{ __('Enregistrer') }}
        </button>
    </div>
</div>