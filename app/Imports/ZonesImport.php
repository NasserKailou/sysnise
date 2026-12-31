<?php

namespace App\Imports;

use App\Imports\Concerns\ValideArbre;
use App\Models\Zone;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Import des zones (première feuille). « id » et « zone_id » relient les lignes du fichier entre elles.
 *
 * Une ligne désigne une zone existante par « id_systeme » (rempli par l'export), sinon par son
 * libellé sous le même parent. Les autres lignes créent de nouvelles zones. Tout ou rien.
 */
class ZonesImport implements ToCollection, WithHeadingRow, WithMultipleSheets
{
    use ValideArbre;

    public int $ajoutees = 0;

    public int $modifiees = 0;

    public int $inchangees = 0;

    public function sheets(): array
    {
        return [0 => $this];
    }

    public function collection(Collection $rows): void
    {
        $rows = $this->controler($rows, 'zone_id', [
            'id_systeme' => ['nullable', 'integer', 'distinct', \App\Support\Regle::existe('zones')],
            'code' => ['nullable', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'niveau' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($rows) {
            /** @var array<string,int> correspondance identifiant du fichier => identifiant en base */
            $correspondance = [];

            // Les parents précèdent toujours leurs enfants (tri fait par controler)
            foreach ($rows as $ligne) {
                $parent = (string) ($ligne['zone_id'] ?? '') === '' ? null : $correspondance[(string) $ligne['zone_id']];

                $valeurs = ['intitule' => trim((string) $ligne['intitule']), 'niveau' => (int) $ligne['niveau'], 'zone_id' => $parent];
                // Une colonne absente du fichier ne vide pas la donnée existante
                foreach (['code', 'latitude', 'longitude'] as $champ) {
                    if ($ligne->has($champ)) {
                        $valeurs[$champ] = $ligne[$champ] === '' ? null : $ligne[$champ];
                    }
                }

                $zone = empty($ligne['id_systeme'])
                    ? Zone::where('intitule', $valeurs['intitule'])->where('zone_id', $parent)->first()
                    : Zone::findOrFail((int) $ligne['id_systeme']);

                if ($zone === null) {
                    $zone = Zone::create($valeurs);
                    $this->ajoutees++;
                } else {
                    $zone->fill($valeurs);
                    if ($zone->isDirty()) {
                        $zone->save();
                        $this->modifiees++;
                    } else {
                        $this->inchangees++;
                    }
                }

                $correspondance[(string) $ligne['id']] = (int) $zone->id;
            }
        });
    }
}
