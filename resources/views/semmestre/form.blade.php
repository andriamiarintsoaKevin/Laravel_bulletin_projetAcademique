<div class="row p-3">
    <div class="col-md-12">
        <div class="form-group mb-3">
            <label for="semmestre" class="form-label fw-bold text-secondary">
                <i class="fa fa-calendar-alt"></i> {{ __('Nom du Semestre') }}
            </label>
            <input 
                type="text" 
                name="semmestre" 
                class="form-control @error('semmestre') is-invalid @enderror" 
                value="{{ old('semmestre', $semmestre?->semmestre) }}" 
                id="semmestre" 
                placeholder="{{ __('Entrez le nom du semestre') }}">
            {!! $errors->first('semmestre', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
    </div>

</div>