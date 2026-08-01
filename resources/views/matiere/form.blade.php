<div class="row p-3">
    <div class="col-md-12">
        <!-- Champ Matière -->
        <div class="form-group mb-3">
            <label for="matiere" class="form-label fw-bold text-secondary">
                <i class="fa fa-book"></i> {{ __('Matière') }}
            </label>
            <input type="text" name="matiere" class="form-control @error('matiere') is-invalid @enderror"
                value="{{ old('matiere', $matiere?->matiere) }}" id="matiere" placeholder="{{ __('Entrez le nom de la matière') }}">
            {!! $errors->first('matiere', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

        <!-- Champ Niveaux -->
        <div class="form-group mb-3">
            <label for="niveaux" class="form-label fw-bold text-secondary">
                <i class="fa fa-layer-group"></i> {{ __('Niveaux') }}
            </label>
            <select name="niveaux" id="niveaux" class="form-control">
                <option value="">{{ __('Choisir un niveau') }}</option>
                <option value="1 ere année" {{ old('niveaux', $matiere?->niveaux) == '1 ere année' ? 'selected' : '' }}>1ère année</option>
                <option value="2 eme année" {{ old('niveaux', $matiere?->niveaux) == '2 eme année' ? 'selected' : '' }}>2ème année</option>
                <option value="3 eme année" {{ old('niveaux', $matiere?->niveaux) == '3 eme année' ? 'selected' : '' }}>3ème année</option>
                <option value="4 eme année" {{ old('niveaux', $matiere?->niveaux) == '4 eme année' ? 'selected' : '' }}>4ème année</option>
                <option value="5 eme année" {{ old('niveaux', $matiere?->niveaux) == '5 eme année' ? 'selected' : '' }}>5ème année</option>
            </select>
        </div>

        <!-- Champ Coefficient -->
        <div class="form-group mb-3">
            <label for="coefficients_id" class="form-label fw-bold text-secondary">
                <i class="fa fa-balance-scale"></i> {{ __('Coefficient') }}
            </label>
            <select name="coefficients_id" id="coefficients_id" class="form-control">
                <option value="">{{ __('Choisir un coefficient') }}</option>
                @foreach ($coefficients as $coefficient)
                    <option value="{{ $coefficient->id }}"
                        {{ old('coefficients_id', $matiere?->coefficients_id) == $coefficient->id ? 'selected' : '' }}>
                        {{ $coefficient->coefficient }}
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