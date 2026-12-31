<?php

namespace App\Http\Controllers;

use App\Imports\ZonesImport;
use App\Models\Zone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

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

    public function upload(Request $request): RedirectResponse
    {
        $request->validate(['fichier' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240']]);
        Excel::import(new ZonesImport(), $request->file('fichier'));

        return back()->with('success', 'Import des zones effectué avec succès.');
    }
}
