<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use App\Models\Quartier;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function index()
    {
        $zones = Zone::with('quartier')->latest()->get();
        return view('zones.index', compact('zones'));
    }

    public function create()
    {
        $quartiers = Quartier::with('ville')->get();
        return view('zones.create', compact('quartiers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code_zone' => 'required|string|max:4',
            'nom' => 'required|string|max:255',
            'quartier_id' => 'required|exists:quartiers,id',
        ]);

        Zone::create($request->all());

        return redirect()->route('zones.index')->with('success', 'Zone ajoutée avec succès.');
    }

    public function edit(Zone $zone)
    {
        $quartiers = Quartier::with('ville')->get();
        return view('zones.edit', compact('zone', 'quartiers'));
    }

    public function update(Request $request, Zone $zone)
    {
        $request->validate([
            'code_zone' => 'required|string|max:4',
            'nom' => 'required|string|max:255',
            'quartier_id' => 'required|exists:quartiers,id',
        ]);

        $zone->update($request->all());

        return redirect()->route('zones.index')->with('success', 'Zone mise à jour avec succès.');
    }

    public function destroy(Zone $zone)
    {
        $zone->delete();
        return redirect()->route('zones.index')->with('success', 'Zone supprimée avec succès.');
    }
}
