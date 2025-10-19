<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\Quartier;
use App\Models\CompteComptable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MembreController extends Controller
{
    /**
     * Affiche le formulaire d'enregistrement (ou wizard)
     */
    public function index()
    {
        $quartiers = Quartier::all();
        $comptes = CompteComptable::all();
        return view('membres.index', compact('quartiers', 'comptes'));
    }

    public function create()
{
    $quartiers = Quartier::all();
    $comptes = CompteComptable::all();
    return view('membres.create', compact('quartiers', 'comptes'));
}


    /**
     * Enregistre un nouveau membre (appelé par AJAX ou POST)
     */
    public function store(Request $request)
    {
        $validated = $this->validateMembre($request);

        // Upload de la photo
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $membre = Membre::create($validated);

        return response()->json([
            'message' => 'Membre enregistré avec succès',
            'membre' => $membre
        ]);
    }

    /**
     * Affiche la liste des membres avec recherche et pagination
     */
    public function liste(Request $request)
    {
        $query = Membre::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('nom', 'like', "%$search%")
                  ->orWhere('prenom', 'like', "%$search%")
                  ->orWhere('numero_piece', 'like', "%$search%");
        }

        $membres = $query->latest()->paginate(10);
        return view('membres.liste', compact('membres'));
    }

    /**
     * Affiche les détails d’un membre
     */
    public function show(Membre $membre)
    {
        return view('membres.show', compact('membre'));
    }

    /**
     * Formulaire d’édition
     */
    public function edit(Membre $membre)
    {
        $quartiers = Quartier::all();
        $comptes = CompteComptable::all();
        return view('membres.edit', compact('membre', 'quartiers', 'comptes'));
    }

    /**
     * Mise à jour du membre
     */
    public function update(Request $request, Membre $membre)
    {
        $validated = $this->validateMembre($request);

        if ($request->hasFile('photo')) {
            if ($membre->photo) Storage::disk('public')->delete($membre->photo);
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $membre->update($validated);

        return redirect()->route('membres.liste')->with('success', 'Membre mis à jour.');
    }

    /**
     * Suppression du membre
     */
    public function destroy(Membre $membre)
    {
        if ($membre->photo) Storage::disk('public')->delete($membre->photo);
        $membre->delete();

        return redirect()->route('membres.liste')->with('success', 'Membre supprimé.');
    }

    /**
     * Validation des données du formulaire membre
     */
    protected function validateMembre(Request $request)
    {
        return $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'date_naissance' => 'nullable|date',
            'lieu_naissance' => 'nullable|string|max:255',
            'contact1' => 'nullable|string|max:30',
            'contact2' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'photo' => 'nullable|image|max:2048',
            'type_piece' => 'nullable|string|max:255',
            'numero_piece' => 'nullable|string|max:255',
            'date_prod_piece' => 'nullable|date',
            'date_expi_piece' => 'nullable|date',
            'parents' => 'nullable|string',
            'ayants_droit' => 'nullable|string',
            'quartier_id' => 'required|exists:quartiers,id',
            'compte_comptable_id' => 'required|exists:comptes_comptables,id',
            'profession' => 'nullable|string|max:255',
            'domicile_statut' => 'nullable|string|max:255',
            'duree_domicile' => 'nullable|string|max:255',
            'categorie_age' => 'nullable|string|max:50',
            'sexe' => 'nullable|in:M,F',
            'civilite' => 'nullable|string|max:10',
            'situation_matrimoniale' => 'nullable|string|max:100',
            'nom_epoux_se' => 'nullable|string|max:255',
            'heritier1' => 'nullable|string|max:255',
            'lien_parente1' => 'nullable|string|max:255',
            'heritier2' => 'nullable|string|max:255',
            'lien_parente2' => 'nullable|string|max:255',
            'heritier3' => 'nullable|string|max:255',
            'lien_parente3' => 'nullable|string|max:255',
            'heritier4' => 'nullable|string|max:255',
            'lien_parente4' => 'nullable|string|max:255',
            'heritier5' => 'nullable|string|max:255',
            'lien_parente5' => 'nullable|string|max:255',
        ]);
    }
}
