<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vente;
use App\Models\Produit;
use App\Models\CompteComptable;
use App\Models\User;
use Illuminate\Support\Facades\DB;
class VenteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    

    public function index()
    {
        $ventes = Vente::with(['produit', 'commercial'])->latest()->paginate(10);
        $produits = Produit::all();
        return view('ventes.index', compact('ventes', 'produits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Récupérer la liste des produits
        $produits = Produit::all();

        // Récupérer les utilisateurs avec profil commercial
        $commerciaux = User::role('commercial')->get();

        // Optionnel: récupérer clients si besoin
        // $clients = Client::all();

        return view('ventes.create', compact('produits', 'commerciaux'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // Validation de base
    $request->validate([
        'panier' => 'required|string', // JSON string
        'date_vente' => 'required|date',
        'commercial_id' => 'required|exists:users,id',
    ]);

    // Décoder le panier JSON
    $panier = json_decode($request->input('panier'), true);

    if (!$panier || !is_array($panier) || count($panier) === 0) {
        return back()->withErrors(['panier' => 'Le panier est vide ou invalide'])->withInput();
    }

    // Pour la transaction (enregistrement atomic)
    DB::beginTransaction();

    try {
        foreach ($panier as $item) {
            // Validation sommaire des données du panier (id, quantite, prix)
            if (
                !isset($item['id'], $item['quantite'], $item['prix']) ||
                !is_numeric($item['quantite']) ||
                $item['quantite'] < 1
            ) {
                throw new \Exception("Données invalides dans le panier");
            }

            // Vérifier que le produit existe et récupérer son prix actuel
            $produit = Produit::findOrFail($item['id']);

            // Calcul total par ligne (prix unitaire * quantité)
            $total = $produit->prix * $item['quantite'];

            // Enregistrer la vente
            Vente::create([
                'produit_id' => $produit->id,
                'commercial_id' => $request->commercial_id,
                'client_id' => $request->input('client_id'), // optionnel si tu gères le client
                'quantite' => $item['quantite'],
                'total' => $total,
                'date_vente' => $request->date_vente,
            ]);
        }

        DB::commit();

        return redirect()->route('ventes.index')->with('success', 'Vente(s) enregistrée(s) avec succès.');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withErrors(['error' => 'Erreur lors de l\'enregistrement de la vente : ' . $e->getMessage()])->withInput();
    }
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
