<?php



/*use App\Models\Membre;
use App\Models\Quartier;
use App\Models\CompteComptable;
use Livewire\Component;
use Livewire\WithFileUploads;


{
    use WithFileUploads;


<?php*/

namespace App\Livewire\Membres;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Membre;
use App\Models\Quartier;
use App\Models\CompteComptable;

class Create extends Component
{
    use WithFileUploads;

    public $nom, $prenom, $date_naissance, $lieu_naissance,
           $contact1, $contact2, $email, $photo,
           $type_piece, $numero_piece, $date_prod_piece, $date_expi_piece,
           $parents, $ayants_droit, $quartier_id, $compte_comptable_id,
           $profession, $domicile_statut, $duree_domicile, $categorie_age,
           $sexe, $civilite, $situation_matrimoniale, $nom_epoux_se;

    public $heritiers = [];

    public function mount()
    {
        $this->heritiers = [
            ['nom' => '', 'lien' => '']
        ];
    }

    public function addHeritier()
    {
        $this->heritiers[] = ['nom' => '', 'lien' => ''];
    }

    public function removeHeritier($index)
    {
        unset($this->heritiers[$index]);
        $this->heritiers = array_values($this->heritiers); // réindexe proprement
    }

    public function store()
    {
        $this->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string',
            'contact1' => 'required|string',
            'contact2' => 'nullable|string',
            'email' => 'nullable|email',
            'type_piece' => 'nullable|string',
            'numero_piece' => 'nullable|string',
            'date_prod_piece' => 'nullable|date',
            'date_expi_piece' => 'nullable|date',
            'parents' => 'nullable|string',
            'ayants_droit' => 'nullable|string',
            'quartier_id' => 'nullable|exists:quartiers,id',
            'compte_comptable_id' => 'nullable|exists:comptes_comptables,id',
            'profession' => 'nullable|string',
            'domicile_statut' => 'nullable|string',
            'duree_domicile' => 'nullable|integer',
            'categorie_age' => 'nullable|string',
            'sexe' => 'nullable|in:masculin,feminin',
            'civilite' => 'nullable|string',
            'situation_matrimoniale' => 'nullable|string',
            'nom_epoux_se' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        $path = null;
        if ($this->photo) {
            $path = $this->photo->store('photos_membres', 'public');
        }

        $data = $this->only([
            'nom', 'prenom', 'date_naissance', 'lieu_naissance',
            'contact1', 'contact2', 'email', 'type_piece', 'numero_piece',
            'date_prod_piece', 'date_expi_piece', 'parents', 'ayants_droit',
            'quartier_id', 'compte_comptable_id', 'profession',
            'domicile_statut', 'duree_domicile', 'categorie_age',
            'sexe', 'civilite', 'situation_matrimoniale', 'nom_epoux_se',
        ]);

        if ($path) {
            $data['photo'] = $path;
        }

        // Ajouter les héritiers au format : heritier1, lien_parente1, heritier2...
        foreach ($this->heritiers as $index => $h) {
            $data["heritier" . ($index + 1)] = $h['nom'] ?? null;
            $data["lien_parente" . ($index + 1)] = $h['lien'] ?? null;
        }

        Membre::create($data);

        session()->flash('success', '✅ Membre enregistré avec succès.');
        $this->resetExcept(['heritiers']);
        $this->heritiers = [['nom' => '', 'lien' => '']]; // réinitialiser proprement
    }

    public function render()

{
    \Log::info('render membre form OK');

    return view('livewire.membres.create', [
        'quartiers' => Quartier::all(),
        'comptes' => CompteComptable::all(),
        'heritiers' => $this->heritiers, // 👈 nécessaire si utilisé dans la vue
    ])->layout('adminlte::page');
}

}
