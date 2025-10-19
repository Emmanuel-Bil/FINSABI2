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
use App\Models\Souscription;
use App\Models\Mise;

class OuvertureCompteController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');

        $comptes = Compte::with(['membre', 'compteComptable', 'tontine'])
            ->when($type, fn($q) => $q->where('type', $type))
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

       // dd($request->all());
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
        } else {
            $request->validate([
                'zone_id' => 'required|exists:zones,id',
                'cycle_tontine_id' => 'required|exists:cycles_tontine,id',
                'mise' => 'required|numeric|min:100',
            ]);
        }

        DB::beginTransaction();

        try {
            // Génération du numéro de compte
            $comptable = CompteComptable::findOrFail($validated['compte_comptable_id']);
            $mois = now()->format('m');
            $annee = now()->format('y');

            if ($validated['type'] === 'tontine') {
               
                $zone = Zone::findOrFail($request->zone_id);
                $prefix = strtoupper($zone->code_zone) . $comptable->code . $mois . $annee;
            } else {
                $prefix = $comptable->numero . $mois . $annee;
            }

            $last = Compte::where('numero_compte', 'like', $prefix . '%')->orderBy('numero_compte', 'desc')->first();
            $increment = $last ? intval(substr($last->numero_compte, -5)) + 1 : 1;
            $numeroCompte = $prefix . str_pad($increment, 5, '0', STR_PAD_LEFT);

            // Création du compte
            $compte = new Compte();
            $compte->membre_id = $validated['membre_id'];
            $compte->type = $validated['type'];
            $compte->numero_compte = $numeroCompte;
            $compte->solde = 0;
            $compte->compte_comptable_id = $validated['compte_comptable_id'];

            // Si tontine, créer la tontine, souscription et mises
            if ($validated['type'] === 'tontine') {
                //dd('TONTINE ! 1'); // ← Ajoute ici
                try {
                    $tontine = Tontine::create([
                        'nom' => 'Mise du ' . now()->format('d-m-Y'),
                        'mise' => $request->mise,
                        'compte_comptable_id' => $validated['compte_comptable_id'],
                        'membre_id' => $validated['membre_id'],
                        'zone_id' => $request->zone_id,
                        'cycle_tontine_id' => $request->cycle_tontine_id,
                    ]);
                } catch (\Exception $e) {
                    dd('Erreur création TONTINE : ', $e->getMessage());
                }


                 //dd('TONTINE ! 2');

                $compte->tontine_id = $tontine->id;
                $compte->save();

                //dd('TONTINE ! 3');

                $souscription = Souscription::create([
                    'membre_id' => $validated['membre_id'],
                    'tontine_id' => $tontine->id,
                    'date_souscription' => now(),
                    'statut' => 'active',
                    'mise_personnalisee' => $request->mise,
                    'compte_id' => $compte->id,
                ]);

                //dd('TONTINE ! 4');

                $cycles = CycleTontine::where('tontine_id', $tontine->id)->get();
                foreach ($cycles as $cycle) {
                    Mise::create([
                        'souscription_id' => $souscription->id,
                        'cycle_id' => $cycle->id,
                        'montant' => $request->mise,
                    ]);
                }

                dd('TONTINE ! 5');

                DB::commit();
                return redirect()->route('comptes.index', ['type' => 'tontine'])
                    ->with('success', '✅ Compte tontine et souscription créés avec succès.');
            }

            // Sinon (épargne)
            $compte->save();

            $panier = [];
            foreach ($request->frais_id as $i => $frais_id) {
                $frais = FraisOuverture::find($frais_id);
                $montant = $request->frais_montant[$i];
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

            $soldeInitial = collect($panier)->firstWhere('description', 'Dépôt initial')['montant'] ?? 0;
            if ($soldeInitial > 0) {
                $compte->increment('solde', $soldeInitial);
            }

            DB::commit();
            return redirect()->route('paiement.facture', $facture->id)
                ->with('success', '✅ Compte épargne créé. Facture générée.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ Erreur: ' . $e->getMessage());
        }
    }
}
