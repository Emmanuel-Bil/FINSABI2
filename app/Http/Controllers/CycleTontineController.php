<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CycleTontineController extends Controller
{
    public function create(Request $request)
{
    $zoneId = $request->query('zone_id');
    $zone = \App\Models\Zone::find($zoneId);
    $codeDefault = 'CT' . now()->format('my') . '-' . strtoupper($zone?->code_zone ?? 'ZONE');      

    


    return view('cycles_tontine.create', compact('zones', 'zoneId'));
}

public function store(Request $request)
{
    $request->validate([
        'zone_id' => 'required|exists:zones,id',
        'date_debut' => 'required|date',
        'date_fin' => 'required|date|after:date_debut',
        'code_cycle' => 'required|unique:cycles_tontine,code_cycle',
    ]);

    \App\Models\CycleTontine::create([
        'zone_id' => $request->zone_id,
        'date_debut' => $request->date_debut,
        'date_fin' => $request->date_fin,
        'mois_cycle' => now()->format('m'),
        'annee_cycle' => now()->format('Y'),
        'code_cycle' => $request->code_cycle,
        'cloture' => false,
        'cloture_automatique' => false,
    ]);

    return redirect()->route('cotisation.journaliere.form')->with('success', 'Cycle créé avec succès');
}

}
