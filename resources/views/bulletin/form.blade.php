<div class="row padding-1 p-1">
    <div class="col-md-12">

        <div class="form-group mb-2 mb20">
            <label for="date_bulletin" class="form-label">{{ __('Date du Bulletin') }}</label>
            <input type="date" name="date_bulletin" class="form-control @error('date_bulletin') is-invalid @enderror"
                value="{{ old('date_bulletin', $bulletin?->date_bulletin) }}" id="date_bulletin"
                placeholder="Date du Bulletin">
            {!! $errors->first(
                'date_bulletin',
                '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>',
            ) !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="semmestres_id" class="form-label">{{ __('Semestre') }}</label>
            <select name="semmestres_id" id="semmestres_id" class="form-control" required>
                <option value="">Choisir un semestre</option>
                @foreach ($semmestres as $semmestres)
                    <option value="{{ $semmestres->id }}"
                        {{ isset($bulletin) && $bulletin->semmestres_id == $semmestres->id ? 'selected' : '' }}>
                        {{ $semmestres->semmestre }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group mb-2 mb20">
            <label for="annees_id" class="form-label">{{ __('Année Scolaire') }}</label>
            <select name="annees_id" id="annees_id" class="form-control" required>
                <option value="">Choisir une année scolaire</option>
                @foreach ($annees as $annees)
                    <option value="{{ $annees->id }}"
                        {{ isset($bulletin) && $bulletin->annees_id == $annees->id ? 'selected' : '' }}>
                        {{ $annees->annees_Scolaire }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group mb-2 mb20">
            <label for="etudiants_id" class="form-label">{{ __('Étudiant') }}</label>
            <select name="etudiants_id" id="etudiants_id" class="form-control" required>
                <option value="">Choisir un étudiant</option>
                @foreach ($etudiants as $etudiants)
                    <option value="{{ $etudiants->id }}"
                        {{ isset($bulletin) && $bulletin->etudiants_id == $etudiants->id ? 'selected' : '' }}>
                        {{ $etudiants->nom }} {{ $etudiants->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Soumettre') }}</button>
    </div>
</div>