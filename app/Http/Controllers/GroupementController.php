<?php

namespace App\Http\Controllers;

use App\Models\Groupement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GroupementController extends Controller
{
    public function index()
    {
        $groupements = Groupement::withCount('personnes')->latest()->paginate(15);
        return view('groupements.index', compact('groupements'));
    }

    public function create()
    {
        return view('groupements.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateGroupement($request);

        DB::beginTransaction();
        try {
            $groupement = Groupement::create($validated);

            if ($request->has('personnes') && is_array($request->personnes)) {
                $this->syncPersonnes($request, $groupement);
            }

            DB::commit();
            return redirect()->route('groupements.index')->with('success', 'Groupement créé avec succès.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(Groupement $groupement)
    {
        $groupement->load('personnes');
        return view('groupements.show', compact('groupement'));
    }

    public function edit(Groupement $groupement)
    {
        $groupement->load('personnes');
        return view('groupements.edit', compact('groupement'));
    }

    public function update(Request $request, Groupement $groupement)
    {
        $validated = $this->validateGroupement($request, $groupement->id);

        DB::beginTransaction();
        try {
            $groupement->update($validated);

            // On remplace la liste des personnes liées par la soumission actuelle
            $groupement->personnes()->delete();
            if ($request->has('personnes') && is_array($request->personnes)) {
                $this->syncPersonnes($request, $groupement);
            }

            DB::commit();
            return redirect()->route('groupements.index')->with('success', 'Groupement mis à jour avec succès.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(Groupement $groupement)
    {
        $groupement->delete();
        return redirect()->route('groupements.index')->with('success', 'Groupement supprimé.');
    }

    /* ===================== Helpers ===================== */

    private function validateGroupement(Request $request, ?int $id = null): array
    {
        return $request->validate([
            // Champs GROUPEMENT (exactement ceux fournis)
            'nom_groupement'          => 'required|string|max:255',
            'numero_enregistrement'   => 'nullable|string|max:100',
            'contact_groupement'      => 'nullable|string|max:30',
            'contact_groupement1'     => 'nullable|string|max:30',
            'contact_groupement2'     => 'nullable|string|max:30',
            'email_groupement'        => 'nullable|email|max:255',
            'adresse_geo_groupement'  => 'nullable|string|max:255',

            // Personnes liées (imbriquées)
            'personnes'                         => 'nullable|array',
            'personnes.*.nom'                   => 'nullable|string|max:255',
            'personnes.*.prenom'                => 'nullable|string|max:255',
            'personnes.*.sexe'                  => 'nullable|in:M,F',
            'personnes.*.date_naissance'        => 'nullable|date',
            'personnes.*.contact1'               => 'nullable|string|max:30',
            'personnes.*.contact2'               => 'nullable|string|max:30',
            'personnes.*.photo'                 => 'nullable|image|max:2048',
            'personnes.*.type_piece'            => 'nullable|string|max:50',
            'personnes.*.numero_piece'          => 'nullable|string|max:100',
            'personnes.*.date_emission'         => 'nullable|date',
            'personnes.*.date_expiration'       => 'nullable|date',
            'personnes.*.fonction'              => 'nullable|string|max:100',
        ]);
    }

    private function syncPersonnes(Request $request, Groupement $groupement): void
    {
        $allowed = [
            'nom','prenom','sexe','date_naissance','contact','photo',
            'type_piece','numero_piece','date_emission','date_expiration','fonction',
        ];

        foreach ($request->personnes as $idx => $raw) {
            $nom = data_get($raw, 'nom');
            $prenom = data_get($raw, 'prenom');
            if (blank($nom) && blank($prenom)) {
                continue;
            }

            $photoFile = data_get($request->file('personnes'), "$idx.photo");
            if ($photoFile) {
                $raw['photo'] = $photoFile->store('photos', 'public');
            }

            $payload = array_intersect_key($raw, array_flip($allowed));

            $groupement->personnes()->create($payload);
        }
    }
}
