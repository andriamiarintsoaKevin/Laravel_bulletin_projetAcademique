<div class="row p-3">
    <div class="col-md-12">
        <!-- Champ Coefficient -->
        <div class="form-group mb-3">
            <label for="coefficient" class="form-label fw-bold text-secondary">
                <i class="fa fa-balance-scale"></i> {{ __('Coefficient') }}
            </label>
            <input type="text" name="coefficient" class="form-control @error('coefficient') is-invalid @enderror"
                value="{{ old('coefficient', $coefficient?->coefficient) }}" id="coefficient"
                placeholder="{{ __('Entrez le coefficient') }}">
            {!! $errors->first('coefficient', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
    </div>

    <!-- Bouton de soumission -->
   
</div>