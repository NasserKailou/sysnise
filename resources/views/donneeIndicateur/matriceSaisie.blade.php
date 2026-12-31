<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 col-lg-12">

            <h5>Saisie des données</h5>

            <form id="form-donnees"
                  method="POST"
                  action="{{ route('donneeIndicateur.matriceSaisie.store') }}">
                @csrf

                <div style="overflow-x:auto;width:100%;">
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <!--<th>Nature</th>-->
                                <th>Indicateur</th>
                                <th>Désagrégations</th>
                                <th>Zone</th>
                                <th>Source</th>
                                <th>Unité</th>
                                {{--<th>Commentaire</th>--}}

                                @foreach($periodesData as $p)
                                    <th>{{ $p->intitule }}</th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($matrice as $m)
                                <tr>
                                    <td>{{ $indicateursData[$m['indicateur_id']] ?? '—' }}</td>
                                    <td>
                                        @forelse($m['desagregations'] as $desagregation)
                                            <span class="badge text-bg-light border">{{ $desagregation }}</span>
                                        @empty
                                            <span class="text-muted">Aucune</span>
                                        @endforelse
                                    </td>
                                    <td>{{ $zones[$m['zone_id']] ?? '—' }}</td>
                                    <td>{{ $sources[$m['source_indicateur_id']] ?? '—' }}</td>
                                    <td>{{ $unites[$m['unite_indicateur_id']] ?? '—' }}</td>

                                    @foreach($periodesData as $p)
                                        <td>
                                            <input type="number" step="any" class="form-control form-control-sm text-end"
                                                   style="min-width: 7rem"
                                                   name="valeurs[{{ $m['cle'] }}][{{ $p->id }}]"
                                                   value="{{ $m['valeurs'][$p->id] ?? '' }}">
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ 5 + $periodesData->count() }}" class="text-muted text-center">
                                        Aucune valeur n’existe encore pour ces indicateurs : utilisez la saisie ligne à ligne ou l’import Excel.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <button type="submit" class="btn btn-primary">
                    Enregistrer
                </button>

            </form>
        </div>
    </div>
</div>
