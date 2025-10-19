<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Compte;
use App\Models\Zone;
use App\Models\CompteComptable;
use App\Models\Souscription;
use App\Models\Alimentation;
use App\Http\Controllers\Api\CompteController;
use App\Http\Controllers\SouscriptionController;
use App\Models\Membre;
use App\Models\Moral;
use App\Http\Controllers\Api\OperationTypeController;
use App\Http\Controllers\Api\CompteComptableController;
use App\Http\Controllers\Api\CycleTontineController;




Route::middleware('api')->group(function () {
    Route::get('/operation-types', [OperationTypeController::class, 'index']);
});


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/dernier-compte/{prefix}', function ($prefix) {
    $lastCompte = Compte::where('numero_compte', 'like', $prefix . '%')
        ->orderBy('numero_compte', 'desc')
        ->first();

    $increment = 1;
    if ($lastCompte) {
        $lastIncrement = (int)substr($lastCompte->numero_compte, strlen($prefix));
        $increment = $lastIncrement + 1;
    }

    $next = str_pad($increment, 5, '0', STR_PAD_LEFT);
    return response()->json(['next' => $next]);
});

Route::get('/generer-numero-compte-tontine', function (Request $request) {
    $zoneId = $request->query('zone_id');
    $compteComptableId = $request->query('compte_comptable_id');

    if (!$zoneId || !$compteComptableId) {
        return response()->json(['numero_compte' => null]);
    }

    $zone = Zone::findOrFail($zoneId);
    $compte = CompteComptable::findOrFail($compteComptableId);

    $codeZone = strtoupper($zone->code_zone);
    $codeComptable = strtoupper($compte->numero);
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
});

// ✅ Routes API Compte
Route::get('/search-comptes', [CompteController::class, 'search']);
Route::get('/compte-par-id/{id}', [CompteController::class, 'getById']);
Route::get('/comptes-par-type/{type}', [CompteController::class, 'getByType']);
Route::get('/compte-par-numero', [CompteController::class, 'findByNumero']);
Route::get('/check-solde/{compte}', [CompteController::class, 'checkSolde']);

// ✅ Souscriptions par zone
Route::get('/souscriptions-par-zone/{zone}', [SouscriptionController::class, 'souscriptionsParZone']);
Route::get('/api/souscriptions-par-zone/{zone}', [SouscriptionController::class, 'parZone'])->name('api.souscriptions.par.zone');
Route::post('/api/zones/{id}/ouvrir-cycle', [ZoneController::class, 'ouvrirCycle']);
Route::post('/api/zones/{zone}/ouvrir-cycle', [CycleTontineController::class, 'ouvrirCycle'])
    ->name('zones.ouvrir-cycle');
Route::prefix('zones')->group(function () {
    Route::post('{id}/ouvrir-cycle', [CycleTontineController::class, 'ouvrirCycle']);
});


Route::post('/zones/{id}/ouvrir-cycle', [CycleTontineController::class, 'ouvrirCycle']);




Route::post('/zones/{id}/ouvrir-cycle', [CycleTontineController::class, 'ouvrirCycle']);

// ✅ Solde zone
Route::get('/zones/{zone}/solde', function ($zoneId) {
    $alimentation = Alimentation::where('zone_id', $zoneId)->latest()->first();
    return response()->json([
        'solde' => $alimentation?->montant_restant ?? 0
    ]);
});

// ✅ Test debug GET params
//use Illuminate\Http\Request;

/*Route::get('/compte-par-numero', function (Request $request) {
    \Log::info('🧪 TEST - Requête GET reçue', [
        'query' => $request->query(),
        'all' => $request->all(),
    ]);

    $type = $request->get('type');
    $numero = $request->get('numero');

    if (!$type || !$numero) {
        return response()->json([
            'error' => true,
            'message' => 'Paramètres manquants.'
        ], 400);
    }

    return response()->json([
        'success' => true,
        'type' => $type,
        'numero' => $numero
    ]);
});*/



Route::get('/check-solde/{id}', function ($id) {
    $compte = Compte::find($id);
    $montant = request('montant');

    if (!$compte) {
        return response()->json(['insuffisant' => true, 'message' => 'Compte non trouvé.']);
    }

    if ($compte->solde < $montant) {
        return response()->json(['insuffisant' => true, 'message' => 'Solde insuffisant.']);
    }

    return response()->json(['insuffisant' => false]);
});


Route::get('/membres/find-by-compte/{numero}', function ($numero) {
    $compte = Compte::with(['membre', 'membreMoral'])->where('numero_compte', $numero)->first();

    if (!$compte) {
        return response()->json(['success' => false, 'message' => 'Aucun compte trouvé']);
    }

    // Infos du compte
    $compteInfo = [
        'id' => $compte->id,
        'numero_compte' => $compte->numero_compte,
        'type' => $compte->type,
        'solde' => $compte->solde ?? 0,
        'date_ouverture' => $compte->created_at?->format('Y-m-d'),
    ];

    // Membre physique
    if ($compte->membre) {
        $m = $compte->membre;
        return response()->json([
            'success' => true,
            'type' => 'physique',
            'compte' => $compteInfo,
            'membre' => [
                'id' => $m->id,
                'nom' => $m->nom,
                'prenom' => $m->prenom,
                'date_naissance' => $m->date_naissance,
                'lieu_naissance' => $m->lieu_naissance,
                'quartier_id' => $m->quartier_id,
                'contact1' => $m->contact1,
                'contact2' => $m->contact2,
                'type_piece' => $m->type_piece,
                'numero_piece' => $m->numero_piece,
            ],
        ]);
    }

    // Membre moral
    if ($compte->membreMoral) {
        $mm = $compte->membreMoral;
        return response()->json([
            'success' => true,
            'type' => 'moral',
            'compte' => $compteInfo,
            'membre' => [
                'id' => $mm->id,
                'raison_sociale' => $mm->raison_sociale,
                'rccm' => $mm->rccm,
                'nif' => $mm->nif,
                'siege_social' => $mm->siege_social,
                'contact1' => $mm->contact1,
                'contact2' => $mm->contact2,
                'date_creation' => $mm->date_creation,
            ],
        ]);
    }

    return response()->json(['success' => false, 'message' => 'Aucun membre lié à ce compte']);
});


// ✅ Utilisateur authentifié (si Sanctum activé)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::middleware('api')->group(function () {
    // Types d'opérations
    Route::get('/operation-types', [OperationTypeController::class, 'index'])->name('api.operation-types');

    // Comptes comptables
    Route::get('/comptes-comptables', [CompteComptableController::class, 'index'])->name('api.comptes-comptables');
});