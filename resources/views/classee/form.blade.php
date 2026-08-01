<div class="row p-3">
    <div class="col-md-12">
        <!-- Champ Classe -->
        <div class="form-group mb-3">
            <label for="classe" class="form-label fw-bold text-secondary">
                <i class="fa fa-school"></i> {{ __('Classe') }}
            </label>
            <input type="text" name="classe" class="form-control @error('classe') is-invalid @enderror"
                value="{{ old('classe', $classee?->classe) }}" id="classe" placeholder="{{ __('Entrez le nom de la classe') }}">
            {!! $errors->first('classe', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
    </div>

    <!-- Bouton de soumission -->
    <div class="col-md-12 mt-3">
        <button type="submit" class="btn btn-success w-100">
            <i class="fa fa-save"></i> {{ __('Enregistrer') }}
        </button>
    </div>
</div>