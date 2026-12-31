@foreach($champs as $nom => $champ)
    <div class="col-12 col-md">
        <label class="form-label" for="champ_{{ $nom }}">{{ $champ['libelle'] }}</label>
        @isset($champ['options'])
            <select id="champ_{{ $nom }}" name="{{ $nom }}" class="form-select @error($nom) is-invalid @enderror" required>
                <option value="">— Choisir —</option>
                @foreach($champ['options'] as $valeur => $libelle)
                    <option value="{{ $valeur }}" @selected(old($nom, $element->{$nom} ?? '') == $valeur)>{{ $libelle }}</option>
                @endforeach
            </select>
        @else
            <input id="champ_{{ $nom }}" name="{{ $nom }}" type="text" maxlength="255" required
                   class="form-control @error($nom) is-invalid @enderror" value="{{ old($nom, $element->{$nom} ?? '') }}">
        @endisset
        @error($nom)<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
@endforeach
