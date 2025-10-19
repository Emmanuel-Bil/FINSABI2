<?php




use Livewire\Livewire;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComptabiliteController;
use App\Http\Controllers\ClassesController;
use App\Livewire\Comptabilite\ClasseComptableComponent;
use App\Http\Livewire\Comptabilite\JournauxComponent;
use App\Http\Livewire\ParametresGenerauxComponent;
use App\Http\Controllers\ConfigurationGeneraleController;
use App\Http\Controllers\AnneeController;
use App\Http\Controllers\PaysController;
use App\Http\Controllers\VilleController;
use App\Http\Controllers\QuartierController;
use App\Http\Controllers\ZoneController;
use App\Http\Controllers\MembreController;
use App\Http\Controllers\AgenceController;
use App\Livewire\Membres\Index;
use App\Livewire\Membres\Create;
use App\Livewire\Membres\Edit;
use App\Livewire\Membres\Show;
use App\Livewire\OuvertureComptes\CreateCompte;
use App\Livewire\Factures\PaiementFacture;
use App\Livewire\TestLivewire;
use App\Livewire\Membres\MembreForm;
use App\Http\Controllers\OuvertureCompteController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\SouscriptionController;
use App\Http\Controllers\CotisationController;
use App\Http\Controllers\AffectationZoneController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\CycleTontineController;
use App\Http\Controllers\DepotController;
use App\Http\Controllers\OperationTypeLineController;
use App\Http\Controllers\RetraitController;
use App\Http\Controllers\AlimentationController;
use Illuminate\Http\Request;
use App\Models\Compte;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\Api\CompteController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\MoralController;
//use App\Http\Controllers\VenteController;
use App\Http\Controllers\CreditController;
use App\Http\Controllers\RemboursementController;
use App\Http\Controllers\ConfigurationComptableController;





/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
//Route::get('/membres', \App\Livewire\Membres::class)->middleware('auth');


Route::resource('comptes/ouverture', OuvertureCompteController::class)
    ->only(['create', 'store', 'index']);

Route::get('/comptes/ouverture/{membre_id}', [OuvertureCompteController::class, 'create'])
    ->name('ouverture.compte.create');

Route::post('/ouverture/compte', [OuvertureCompteController::class, 'store'])->name('ouverture.compte.store');
Route::get('/paiement/{facture_id}', [PaiementController::class, 'showFacture'])->name('paiement.facture');

Route::get('/paiement/facture/{id}', [PaiementController::class, 'show'])->name('paiement.facture');
Route::post('/paiements', [PaiementController::class, 'store'])->name('paiements.store');
Route::get('/comptes', [App\Http\Controllers\OuvertureCompteController::class, 'index'])->name('comptes.index');
Route::get('/api/generer-numero-compte-tontine', [App\Http\Controllers\OuvertureCompteController::class, 'genererNumeroCompteTontine']);



Route::get('/cotisations/journaliere', [CotisationController::class, 'formJournaliere'])->name('cotisation.journaliere.form');
Route::get('/cotisations', [CotisationController::class, 'index'])->name('cotisations.index');
Route::post('/cotisations', [CotisationController::class, 'store'])->name('cotisations.store');
Route::post('/cotisations/masse', [CotisationController::class, 'cotisationDeMasse'])->name('cotisations.masse');
Route::post('/cotisations/panier/valider', [CotisationController::class, 'validerPanier'])
    ->name('cotisations.panier.valider');
Route::delete('/cotisations/panier/{id}', [CotisationController::class, 'supprimerDuPanier'])->name('cotisations.panier.supprimer');
Route::get('/cotisations/historique', [CotisationController::class, 'historique'])->name('cotisations.historique');

Route::get('/cotisations/{cotisation}/imprimer', [CotisationController::class, 'imprimer'])->name('cotisations.pdf');
Route::get('/cotisations/historique/pdf', [\App\Http\Controllers\CotisationController::class, 'exportHistoriquePDF'])->name('cotisations.historique.pdf');
Route::get('/cotisations/export-excel', [\App\Http\Controllers\CotisationController::class, 'exportExcel'])->name('cotisations.historique.excel');
Route::get('/commissions/detail', [CommissionController::class, 'detail'])->name('commissions.detail');
Route::get('/commissions/resume', [CommissionController::class, 'resume'])->name('commissions.resume');




Route::post('/cotisations/rechercher', [\App\Http\Controllers\CotisationController::class, 'rechercher'])
    ->name('cotisations.rechercher');
//Route::get('/api/souscriptions-par-zone/{zone}', [\App\Http\Controllers\CotisationController::class, 'souscriptionsParZone']);
Route::get('/api/souscriptions-par-zone/{zone}', [CotisationController::class, 'souscriptionsParZone']);


Route::get('/affectations', [AffectationZoneController::class, 'index'])->name('affectations.index');
Route::post('/affectations/{user}', [AffectationZoneController::class, 'store'])->name('affectations.store');
Route::get('/affectations/{user?}', [AffectationZoneController::class, 'index'])->name('affectations.index');

// Zones
Route::get('/utilisateurs/{user}/zones', [AffectationZoneController::class, 'edit'])->name('users.zones.edit');
Route::post('/utilisateurs/{user}/zones', [AffectationZoneController::class, 'update'])->name('users.zones.update');

// Liste récapitulative
Route::get('/affectations/repartition', [AffectationZoneController::class, 'repartition'])->name('zones.repartition');



Route::get('/utilisateurs', [UserRoleController::class, 'index'])->name('users.list');


Route::get('/utilisateurs/{user}/roles', [UserRoleController::class, 'edit'])->name('users.roles.edit');
Route::post('/utilisateurs/{user}/roles', [UserRoleController::class, 'update'])->name('users.roles.update');




Route::resource('souscriptions', SouscriptionController::class);

Route::get('/membres', [MembreController::class, 'index'])->name('membres.index');
Route::get('membres/create', [MembreController::class, 'create'])->name('membres.create');
Route::post('/membres', [MembreController::class, 'store'])->name('membres.store');
Route::get('/membres/liste', [MembreController::class, 'liste'])->name('membres.liste');
Route::get('/membres/{membre}', [MembreController::class, 'show'])->name('membres.show');
Route::get('/membres/{membre}/edit', [MembreController::class, 'edit'])->name('membres.edit');
Route::put('/membres/{membre}', [MembreController::class, 'update'])->name('membres.update');
Route::delete('/membres/{membre}', [MembreController::class, 'destroy'])->name('membres.destroy');
Route::get('/membres/form-partial/{type}', [MembreController::class, 'getFormPartial']);


Route::post('/comptes/ouverture', [OuvertureCompteController::class, 'store'])->name('comptes.ouverture.store');


Route::get('/comptabilite/classes', ClasseComptableComponent::class)->name('compta.classes');


Route::get('/comptabilite/classes', function () {
    return view('comptabilite.classes');
})->name('compta.classes');

Route::get('/comptabilite', function () {
    return view('comptabilite.index'); // ou le chemin réel de ta vue Blade
})->name('comptabilite.index');

Route::get('/comptabilite/journaux', function () {
    return view('comptabilite.journaux');
})->name('comptabilite.journaux');

Route::get('/comptabilite/gestion', function () {
    return view('comptabilite.index2');
})->name('comptabilite.gestion');

Route::get('/parametres-generaux', function () {
    return view('configuration-generale'); // nom de ta vue Blade, garde ce nom ou renomme selon ta préférence
})->name('parametres.generaux');

Route::resource('villes', VilleController::class);
Route::get('/villes-par-pays/{pays}', function ($paysId) {
    return \App\Models\Ville::where('pays_id', $paysId)->get();
})->name('villes.par.pays');


Route::resource('agences', AgenceController::class);
Route::resource('zones', \App\Http\Controllers\ZoneController::class);
Route::resource('quartiers', QuartierController::class);
Route::resource('pays', PaysController::class);
Route::resource('annees', AnneeController::class);
Route::resource('classes', ClassesController::class);
Route::get('/comptabilite', [ComptabiliteController::class, 'index'])->name('comptabilite.index');
Route::post('/comptabilite/store', [ComptabiliteController::class, 'store'])->name('comptabilite.store');
Route::put('/comptabilite/update/{type}/{id}', [ComptabiliteController::class, 'update'])->name('comptabilite.update');
Route::delete('/comptabilite/destroy/{type}/{id}', [ComptabiliteController::class, 'destroy'])->name('comptabilite.destroy');

Route::get('/', function () {
    return redirect()->route('login'); // redirige vers la page de connexion
});

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->name('dashboard');


/*Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth']);*/

// routes/api.php (de préférence, car c’est une API)


Route::get('/souscriptions-par-zone/{zone}', [SouscriptionController::class, 'parZone']);
Route::post('/cotisations/valider-panier', [CotisationController::class, 'validerPanier'])->name('cotisations.validerPanier');
//Route::get('/cotisations/valider-panier', [CotisationController::class, 'validerPanier']);



Route::get('/cycles-tontine/create', [CycleTontineController::class, 'create'])->name('cycles-tontine.create');
Route::post('/cycles-tontine', [CycleTontineController::class, 'store'])->name('cycles-tontine.store');
Route::get('/souscriptions-par-zone/{zone}', [SouscriptionController::class, 'souscriptionsParZone']);
Route::get('/depots', [DepotController::class, 'index'])->name('depots.index');
Route::post('/depots', [DepotController::class, 'store'])->name('depots.store');

Route::prefix('admin/operation-lines')->name('operation-lines.')->group(function () {
    Route::get('/', [OperationTypeLineController::class, 'index'])->name('index');
    Route::get('/{type}/edit', [OperationTypeLineController::class, 'edit'])->name('edit');
    Route::put('/{type}', [OperationTypeLineController::class, 'update'])->name('update');
});


Route::get('/retraits', [RetraitController::class, 'index'])->name('retraits.index');
Route::post('/retraits/rechercher', [RetraitController::class, 'ajaxRechercher'])->name('retraits.ajax.rechercher');
Route::post('/retraits/store', [RetraitController::class, 'ajaxStore'])->name('retraits.ajax.store');
Route::get('/retraits/create', [RetraitController::class, 'create'])->name('retraits.create');



Route::prefix('depots')->group(function () {
    Route::get('/', [DepotController::class, 'index'])->name('depots.index');
    Route::post('/ajax/rechercher', [DepotController::class, 'ajaxRechercher'])->name('depots.ajax.rechercher');
    Route::post('/ajax/store', [DepotController::class, 'ajaxStore'])->name('depots.ajax.store');
});


Route::get('/depots/recu/pdf/{id}', [DepotController::class, 'imprimerRecu'])->name('depots.recu.pdf');

Route::get('/retraits/{retrait}/recu', [\App\Http\Controllers\RetraitController::class, 'recu'])
    ->name('retraits.recu');
    
Route::prefix('admin/alimentations')->name('alimentations.')->group(function () {
    Route::get('/', [AlimentationController::class, 'index'])->name('index');
    Route::get('/create', [AlimentationController::class, 'create'])->name('create');
    Route::post('/', [AlimentationController::class, 'store'])->name('store');
    Route::get('/{alimentation}/edit', [AlimentationController::class, 'edit'])->name('edit');
    Route::put('/{alimentation}', [AlimentationController::class, 'update'])->name('update');
    Route::delete('/{alimentation}', [AlimentationController::class, 'destroy'])->name('destroy');
});
Route::resource('alimentations', AlimentationController::class);

Route::get('/alimentations/{id}/recu', [AlimentationController::class, 'recu'])->name('alimentations.recu');
Route::get('/compte-par-numero', [\App\Http\Controllers\CotisationController::class, 'rechercherCompte']);



Route::get('/api/compte-par-numero', function (Request $request) {
    $zoneId = $request->query('zone_id');
    $numero = $request->query('numero');

    // ✅ Vérification des paramètres
    if (!$zoneId || !$numero) {
        return response()->json([
            'error' => true,
            'message' => 'Paramètres manquants.'
        ], 400);
    }

    // 🔍 Recherche du compte
    $compte = Compte::with(['membre', 'souscriptions'])
        ->where('zone_id', $zoneId)
        ->where('numero_compte', $numero)
        ->first();

    if (!$compte) {
        return response()->json([
            'error' => true,
            'message' => 'Aucun compte trouvé.'
        ], 404);
    }

    // 🔁 Récupérer la souscription active
    $souscription = $compte->souscriptions()->latest()->first();

    if (!$souscription) {
        return response()->json([
            'error' => true,
            'message' => 'Aucune souscription liée à ce compte.'
        ], 404);
    }

    // ✅ Réponse complète
    return response()->json([
        'compte_id' => $compte->id,
        'souscription_id' => $souscription->id,
        'numero_compte' => $compte->numero_compte,
        'membre' => [
            'nom' => $compte->membre->nom,
            'prenom' => $compte->membre->prenom,
            'contact' => $compte->membre->contact1,
            'numero_piece' => $compte->membre->numero_piece,
            'date_delivrance_piece' => $compte->membre->date_delivrance_piece,
            'date_expiration_piece' => $compte->membre->date_expiration_piece,
            'photo' => $compte->membre->photo,
        ],
        'mise' => $souscription->getMiseActuelle(),
        'position' => $souscription->getPositionActuelle(),
    ]);
});

/*************************************************************************************************************** */


/*Route::get('produits/create', [ProduitController::class, 'create'])->name('produits.create');
Route::post('produits/index', [ProduitController::class, 'index'])->name('produits.index');
Route::post('produits', [ProduitController::class, 'store'])->name('produits.store');*/
Route::resource('produits', ProduitController::class)->only([
    'index', 'create', 'store', 'edit', 'update', 'destroy'
]);



Route::resource('credits', CreditController::class);


Route::resource('ventes', VenteController::class);


Route::resource('moraux', MoralController::class);
Route::resource('groupements', GroupementController::class);

Route::get('/ouverture-compte/moral/{id}', [OuvertureCompteController::class, 'createMoral'])->name('ouverture.moral.create');
Route::post('/ouverture-compte/moral', [OuvertureCompteController::class, 'storeMoral'])->name('ouverture.moral.store');


Route::get('/comptes/create-moral/{id}', [App\Http\Controllers\OuvertureCompteController::class, 'createMoral'])
    ->name('comptes.createMoral');

Route::get('ouverture/moral/{id}', [OuvertureCompteController::class, 'createMoral'])->name('ouverture.compte.moral');
Route::post('ouverture/moral/store', [OuvertureCompteController::class, 'storeMoral'])->name('ouverture.compte.storeMoral');

Route::post('/credits/{id}/debloquer', [CreditController::class, 'debloquer'])
    ->name('credits.debloquer');
Route::get('/credits/{credit}/debloquer', [\App\Http\Controllers\CreditController::class, 'showDebloquer'])->name('credits.debloquer.show');
Route::post('/credits/{credit}/debloquer', [\App\Http\Controllers\CreditController::class, 'debloquer'])->name('credits.debloquer');
Route::get('/credits/{credit}/amortissement', [App\Http\Controllers\CreditController::class, 'amortissement'])
    ->name('credits.amortissement');
Route::get('/credits/{credit}/echeancier/pdf', [App\Http\Controllers\CreditController::class, 'exportEcheancierPdf'])
    ->name('credits.echeancier.pdf');

Route::post('/cycles/nouveau', [App\Http\Controllers\CotisationController::class, 'ouvrirNouveauCycle'])
     ->name('cycles.nouveau');


Route::get('/credits/{credit}/remboursements/create', [RemboursementController::class, 'create'])->name('remboursements.create');
Route::post('/credits/{credit}/remboursements', [RemboursementController::class, 'store'])->name('remboursements.store');

Route::resource('configuration_comptable', ConfigurationComptableController::class);

Auth::routes();



Route::middleware(['web','auth'])->group(function () {
    Route::post('cotisations/ouvrir-cycle', [CotisationController::class, 'ouvrirCycle'])
        ->name('cotisations.ouvrirCycle');
});

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

