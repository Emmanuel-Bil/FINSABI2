<?php

namespace App\Http\Controllers;

use App\Models\Moral;
use App\Models\Personne;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MoralController extends Controller
{
    public function index()
    {
        $moraux = Moral::withCount('personnes')->latest()->paginate(15);
        return view('moraux.index', compact('moraux'));
    }

    public function create()
    {
        return view('moraux.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateMoral($request);

        DB::beginTransaction();
        try {
            // Création du Moral
            $moral = Moral::create($validated);

            // Personnes liées (optionnel)
            if ($request->has('personnes') && is_array($request->personnes)) {
                $this->syncPersonnes($request, $moral);
            }

            DB::commit();
            return redirect()->route('moraux.index')->with('success', 'Personne morale créée avec succès.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(Moral $moral)
    {
        $moral->load('personnes');
        return view('moraux.show', compact('moral'));
    }

    public function edit(Moral $moral)
    {
        $moral->load('personnes');
        return view('moraux.edit', compact('moral'));
    }

    public function update(Request $request, Moral $moral)
    {
        $validated = $this->validateMoral($request, $moral->id);

        DB::beginTransaction();
        try {
            $moral->update($validated);

            // Remplacer la liste des personnes liées par la soumission actuelle
            $moral->personnes()->delete();
            if ($request->has('personnes') && is_array($request->personnes)) {
                $this->syncPersonnes($request, $moral);
            }

            DB::commit();
            return redirect()->route('moraux.index')->with('success', 'Personne morale mise à jour avec succès.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(Moral $moral)
    {
        $moral->delete();
        return redirect()->route('moraux.index')->with('success', 'Personne morale supprimée.');
    }

    /* ===================== Helpers ===================== */

    private function validateMoral(Request $request, ?int $id = null): array
    {
        return $request->validate([
            // Champs MORAL (exactement ceux fournis)
            'raison_sociale'   => 'required|string|max:255',
            'forme_juridique'  => 'nullable|string|max:255',
            'rccm'             => 'nullable|string|max:100',
            'nif'              => 'nullable|string|max:100',
            'siege_social'     => 'nullable|string|max:255',
            'contact1'         => 'nullable|string|max:30',
            'contact2'         => 'nullable|string|max:30',
            'email'            => 'nullable|email|max:255',
            'date_creation'    => 'nullable|date',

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

    /**
     * Crée toutes les personnes envoyées (en ignorant les lignes vides).
     * Gère l’upload photo imbriqué: personnes.{i}.photo
     */
    private function syncPersonnes(Request $request, Moral $moral): void
    {
        $allowed = [
            'nom','prenom','sexe','date_naissance','contact1','contact2','photo',
            'type_piece','numero_piece','date_emission','date_expiration','fonction',
        ];

        foreach ($request->personnes as $idx => $raw) {
            // ignore si pas de nom ni prénom (ligne vide)
            $nom = data_get($raw, 'nom');
            $prenom = data_get($raw, 'prenom');
            if (blank($nom) && blank($prenom)) {
                continue;
            }

            // Upload photo (si fournie)
            $photoFile = data_get($request->file('personnes'), "$idx.photo");
            if ($photoFile) {
                $raw['photo'] = $photoFile->store('photos', 'public');
            }

            // Whitelist des colonnes autorisées
            $payload = array_intersect_key($raw, array_flip($allowed));

            $moral->personnes()->create($payload);
        }
    }
}
