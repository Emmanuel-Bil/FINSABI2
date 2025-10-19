<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Compte;
use App\Models\Facture;
use App\Models\LigneFacture;
use App\Models\Membre;
use App\Models\Zone;
use App\Models\FraisOuverture;
use App\Models\CompteComptable;
use App\Models\CycleTontine;
use App\Models\Tontine;

class OuvertureCompteController extends Controller
{
    public function index(Request $request)
{
    $type = $request->query('type');

    $comptes = Compte::with(['membre', 'compteComptable', 'tontine'])
        ->when($type, function ($query, $type) {
            $query->where('type', $type);
        })
        ->orderBy('created_at', 'desc')
        ->get();

    return view('comptes.index', compact('comptes', 'type'));
}


  
    public function create($membre_id)
    {
        $membre = Membre::findOrFail($membre_id);
        $comptes_comptables = CompteComptable::all();
        $zones = Zone::all();
        $cycles = CycleTontine::all();
        $frais = FraisOuverture::all();

        return view('comptes.ouverture', compact(
            'membre', 'comptes_comptables', 'zones', 'cycles', 'frais'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'membre_id' => 'required|exists:membres,id',
            'type' => 'required|in:epargne,tontine',
            'compte_comptable_id' => 'required|exists:comptes_comptables,id',
        ]);

        if ($validated['type'] === 'epargne') {
            $request->validate([
                'frais_id' => 'required|array',
                'frais_id.*' => 'exists:frais_ouverture,id',
                'frais_montant' => 'required|array',
                'frais_montant.*' => 'numeric|min:0',
                'depot_initial' => 'nullable|numeric|min:0',
            ]);
        }

        

        DB::beginTransaction();

        try {
            // Générer numéro de compte
            $compteComptable = CompteComptable::findOrFail($validated['compte_comptable_id']);
            $prefix = $compteComptable->numero . now()->format('my'); // MMYY

            $last = Compte::where('numero_compte', 'like', $prefix . '%')
                ->orderBy('numero_compte', 'desc')
                ->first();

            $increment = $last ? intval(substr($last->numero_compte, -5)) + 1 : 1;
            $numeroCompte = $prefix . str_pad($increment, 5, '0', STR_PAD_LEFT);

            $compte = new Compte();
            $compte->membre_id = $validated['membre_id'];
            $compte->type = $validated['type'];
            $compte->numero_compte = $numeroCompte;
            $compte->solde = 0;
            $compte->compte_comptable_id = $validated['compte_comptable_id'];

            // Tontine ?
            if ($validated['type'] === 'tontine') {
                $request->validate([
                    'zone_id' => 'required|exists:zones,id',
                    'cycle_tontine_id' => 'required|exists:cycles_tontine,id',
                    'mise' => 'required|numeric|min:100',
                ]);

                $tontine = Tontine::create([
                    'nom' => 'Mise du ' . now()->format('d-m-Y'),
                    'mise' => $request->mise,
                    'compte_comptable_id' => $validated['compte_comptable_id'],
                    'membre_id' => $validated['membre_id'],
                    'zone_id' => $request->zone_id,
                    'cycle_tontine_id' => $request->cycle_tontine_id,
                ]);

                $compte->tontine_id = $tontine->id;
            }

            $compte->save();

            // Épargne : création de facture
            if ($validated['type'] === 'epargne') {
                $panier = [];
                $frais_ids = $request->frais_id;
                $montants = $request->frais_montant;

                foreach ($frais_ids as $i => $frais_id) {
                    $frais = FraisOuverture::find($frais_id);
                    $montant = $montants[$i];
                    if ($frais && $montant > 0) {
                        $panier[] = [
                            'description' => $frais->libelle,
                            'montant' => $montant,
                            'compte_comptable_id' => $frais->compte_comptable_id,
                        ];
                    }
                }

                if ($request->filled('depot_initial') && $request->depot_initial > 0) {
                    $panier[] = [
                        'description' => 'Dépôt initial',
                        'montant' => $request->depot_initial,
                        'compte_comptable_id' => $validated['compte_comptable_id'],
                    ];
                }

                $facture = Facture::create([
                    'membre_id' => $validated['membre_id'],
                    'compte_id' => $compte->id,
                    'montant_total' => collect($panier)->sum('montant'),
                    'est_regle' => false,
                ]);

                foreach ($panier as $item) {
                    LigneFacture::create([
                        'facture_id' => $facture->id,
                        'description' => $item['description'],
                        'montant' => $item['montant'],
                        'compte_comptable_id' => $item['compte_comptable_id'],
                    ]);

            }

               // Chercher le dépôt initial dans le panier
                $soldeInitial = 0;
                foreach ($panier as $item) {
                    if (strtolower($item['description']) === 'dépôt initial') {
                        $soldeInitial = $item['montant'];
                        break;
                    }
                }

                // Ajouter au solde du compte s’il y a un dépôt initial
                if ($soldeInitial > 0) {
                    $compte->increment('solde', $soldeInitial);
                }

                DB::commit();
                return redirect()->route('paiement.facture', $facture->id)
                    ->with('success', '✅ Compte créé avec succès. Facture générée.');
            }

            DB::commit();
            return redirect()->route('comptes.index')->with('success', '✅ Compte tontine créé.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ Erreur: ' . $e->getMessage());
        }
    }

    public function genererNumeroCompteTontine(Request $request)
        {
            $zoneId = $request->query('zone_id');
            $compteComptableId = $request->query('compte_comptable_id');

            if (!$zoneId || !$compteComptableId) {
                return response()->json(['numero_compte' => null]);
            }

            $zone = Zone::find($zoneId);
            $compteComptable = CompteComptable::find($compteComptableId);

            if (!$zone || !$compteComptable) {
                return response()->json(['numero_compte' => null]);
            }

            $codeZone = strtoupper($zone->code_zone);
            $codeComptable = $compteComptable->code;
            $mois = now()->format('m');
            $annee = now()->format('y');
            $prefix = $codeZone . $codeComptable . $mois . $annee;

            $last = Compte::where('type', 'tontine')
                ->where('numero_compte', 'like', $prefix . '%')
                ->orderBy('numero_compte', 'desc')
                ->first();

            $increment = $last ? intval(substr($last->numero_compte, -5)) + 1 : 1;
            $numeroCompte = $prefix . str_pad($increment, 5, '0', STR_PAD_LEFT);

            return response()->json(['numero_compte' => $numeroCompte]);
        }

}
