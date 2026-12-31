<?php

namespace App\Http\Controllers;

use App\Exports\TableauExport;
use App\Imports\ZonesImport;
use App\Models\Zone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Écran des zones (l'arborescence elle-même est gérée par Ajax\ZoneController). */
class ZoneController extends Controller
{
    public function index()
    {
        return view('zone.index', ['zones' => Zone::all(), 'breadcrumb' => 'Référentiel > Zones']);
    }

    public function showUploadForm()
    {
        return view('zone.upload');
    }

    /** « id_systeme » désigne la zone existante ; « id » et « zone_id » relient les lignes du fichier. */
    public function export(): BinaryFileResponse
    {
        $lignes = Zone::query()->orderBy('niveau')->orderBy('intitule')->get()->map(fn (Zone $z) => [
            $z->id, $z->id, $z->zone_id, $z->intitule, $z->code, $z->latitude, $z->longitude, $z->niveau,
        ]);

        return Excel::download(
            new TableauExport(['id_systeme', 'id', 'zone_id', 'intitule', 'code', 'latitude', 'longitude', 'niveau'], $lignes),
            'zones_'.now()->format('Y-m-d').'.xlsx'
        );
    }

    public function upload(Request $request): RedirectResponse
    {
        $request->validate(['fichier' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240']]);
        $import = new ZonesImport();
        Excel::import($import, $request->file('fichier'));

        return back()->with('success', "Import des zones terminé : {$import->ajoutees} ajoutée(s), {$import->modifiees} modifiée(s), {$import->inchangees} inchangée(s).");
    }
}
