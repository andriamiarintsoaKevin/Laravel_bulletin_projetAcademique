<div class="row padding-1 p-1">
    <div class="col-md-12">

        <div class="form-group mb-2 mb20" style="display: none">
            <label for="bulletins_id" class="form-label">{{ __('Bulletins Id') }}</label>
            <input type="text" name="bulletins_id" class="form-control @error('bulletins_id') is-invalid @enderror"
                value={{ $maxIdB }}>
        </div>
        <div class="form-group mb-2 mb20">
            <label for="matieres_id" class="form-label">{{ __('Matiere') }}</label>
            <select name="matieres_id" id="matieres_id" class="form-control" required onclick="sel()">
                <option value="">Choisir une Matiere</option>
                @foreach ($matieres as $matieres)
                    <option id="opt" value="{{ $matieres->id }}"
                        coef ="{{ $matieres->coefficients->coefficient }}"
                        {{ isset($contenir) && $contenir->matieres_id == $matieres->id ? 'selected' : '' }}>
                        {{ $matieres->matiere }} - {{ $matieres->niveaux }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group mb-2 mb20">
            <label for="notes" class="form-label">{{ __('Note') }}</label>
            <input type="text" name="notes" id="notes" placeholder="Notes" onblur="nt()"
                oninput="validateNotes(this)" class="form-control">
        </div>
        <div class="form-group mb-2 mb20">
            <label for="note" class="form-label">{{ __('Note pondéré') }}</label>
            <input type="text" name="note" class="form-control @error('note') is-invalid @enderror"
                value="{{ old('', $contenir?->note) }}" id="note" readonly>
            {!! $errors->first('', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="observation" class="form-label">{{ __('Observation') }}</label>
            <input type="text" name="observation" class="form-control @error('observation') is-invalid @enderror"
                value="{{ old('', $contenir?->observation) }}" id="observation" placeholder="Observation">
            {!! $errors->first('observation', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Enregistrer') }}</button>
    </div>
</div>
<script>
    function validateNotes(input) {
        // Supprimer tout caractère non numérique ou non décimal
        input.value = input.value.replace(/[^0-9.]/g, '');

        if (parseFloat(input.value) > 20) {
            input.value = 20;
        }
        if (parseFloat(input.value) < 0) {
            input.value = 0;
        }
    }

    function nt() {
        // Récupérer l'élément <select> et l'option sélectionnée
        var matieresSelect = document.getElementById('matieres_id');
        var selectedOption = matieresSelect.options[matieresSelect.selectedIndex];

        // Récupérer le coefficient depuis l'attribut personnalisé "coef"
        var coefficient = selectedOption.getAttribute('coef');

        // Récupérer la valeur de la note saisie
        var notes = document.getElementById('notes').value;

        // Vérifier si les valeurs sont valides
        if (coefficient && notes) {
            // Calculer la note pondérée
            var notePonderee = parseFloat(notes) * parseFloat(coefficient);

            // Mettre à jour le champ "note" avec la note pondérée
            document.getElementById('note').value = notePonderee.toFixed(2); // Arrondi à 2 décimales
        } else {
            alert("Veuillez sélectionner une matière et entrer une note valide.");
        }
    }

    function sel() {
        var notes = document.getElementById('notes');
        notes.value = ''
        document.getElementById('note').value = ''

    }
</script>
