<?php

namespace App\Http\Controllers;

use App\Models\Alimentation;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlimentationController extends Controller
{
    /**
     * Liste des alimentations
     */
    public function index()
    {
        $alimentations = Alimentation::with(['user', 'zone'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('alimentations.index', compact('alimentations'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $users = User::whereHas('zones')->get(); // Users liés à des zones
        $zones  = Zone::all();

        return view('alimentations.create', compact('users', 'zones'));
    }

    /**
     * Stocker une nouvelle alimentation
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'          => 'required|exists:users,id',
            'zone_id'          => 'required|exists:zones,id',
            'montant_initial'  => 'required|numeric|min:1000',
            'description'      => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            Alimentation::create([
                'user_id'         => $request->user_id,
                'zone_id'         => $request->zone_id,
                'montant_initial' => $request->montant_initial,
                'montant_restant' => $request->montant_initial,
                'description'     => $request->description,
            ]);
        });

        return redirect()->route('alimentations.index')
            ->with('success', '✅ Alimentation créée avec succès.');
    }



    public function show($id)
        {
            $alimentation = Alimentation::with(['user', 'zone'])->findOrFail($id);

            return view('alimentations.show', compact('alimentation'));
        }


    /**
     * Éditer une alimentation
     */
    public function edit(Alimentation $alimentation)
    {
        $users = User::whereHas('zones')->get();
        $zones  = Zone::all();

        return view('alimentations.edit', compact('alimentation', 'users', 'zones'));
    }

    /**
     * Mettre à jour une alimentation
     */
    public function update(Request $request, Alimentation $alimentation)
    {
        $request->validate([
            'user_id'          => 'required|exists:users,id',
            'zone_id'          => 'required|exists:zones,id',
            'montant_initial'  => 'required|numeric|min:1000',
            'description'      => 'nullable|string|max:255',
        ]);

        $alimentation->update([
            'user_id'         => $request->user_id,
            'zone_id'         => $request->zone_id,
            'montant_initial' => $request->montant_initial,
            'description'     => $request->description,
        ]);

        return redirect()->route('alimentations.index')
            ->with('success', '✅ Alimentation mise à jour avec succès.');
    }

    /**
     * Supprimer une alimentation
     */
    public function destroy(Alimentation $alimentation)
    {
        $alimentation->delete();
        return back()->with('success', '🗑️ Alimentation supprimée.');
    }

    /**
     * Impression de recu après validation 
     */


    public function recu($id)
    {
        $alimentation = Alimentation::with(['zone', 'user'])->findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('alimentations.recu', compact('alimentation'))
            ->setPaper('a5', 'landscape');
        return $pdf->download('recu_alimentation_' . $id . '.pdf');
    }

    
    

    

}
