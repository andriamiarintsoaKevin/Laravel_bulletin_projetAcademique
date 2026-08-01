<div class="row p-3">
    <div class="col-md-12">
        <!-- Champ Année Scolaire -->
        <div class="form-group mb-3">
            <label for="annees_Scolaire" class="form-label fw-bold text-secondary">
                <i class="fa fa-calendar-alt"></i> {{ __('Année Scolaire') }}
            </label>
            <input type="text" name="annees_Scolaire" class="form-control @error('annees_Scolaire') is-invalid @enderror"
                value="{{ old('annees_Scolaire', $annee?->annees_Scolaire) }}" id="annees_Scolaire"
                placeholder="{{ __('Entrez l\'année scolaire') }}">
            {!! $errors->first('annees_Scolaire', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
    </div>

    <!-- Bouton de soumission -->
    <div class="col-md-12 mt-3">
        <button type="submit" class="btn btn-success w-100">
            <i class="fa fa-save"></i> {{ __('Enregistrer') }}
        </button>
    </div>
</div>