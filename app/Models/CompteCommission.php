<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompteCommission extends Model
{
    protected $table = 'comptes_commission';

    protected $fillable = [
        'zone_id',
        'membre_id',
        'cycle_tontine_id',
        'solde',
        'description',
    ];

    /********************************
     * RELATIONS
     ********************************/

    /**
     * Une zone peut avoir plusieurs comptes commission
     */
    public function zone()
    {
        return $this->belongsTo(Zone::class, 'zone_id');
    }

    /**
     * Un compte commission peut être lié à un membre
     */
    public function membre()
    {
        return $this->belongsTo(Membre::class, 'membre_id');
    }

    /**
     * Un compte commission est lié à un cycle tontine
     */
    public function cycleTontine()
    {
        return $this->belongsTo(CycleTontine::class, 'cycle_tontine_id');
    }

    /**
     * Liste des transactions liées à ce compte
     */
    public function transactions()
    {
        return $this->hasMany(TransactionCommission::class, 'compte_commission_id');
    }

    /********************************
     * MÉTHODES DE GESTION DE SOLDE
     ********************************/

    /**
     * Créditer le compte commission
     */
    public function crediter($montant, $description = null)
    {
        $this->increment('solde', $montant);

        return $this->transactions()->create([
            'montant' => $montant,
            'type' => 'credit',
            'description' => $description,
        ]);
    }

    /**
     * Débiter le compte commission
     */
    public function debiter($montant, $description = null)
    {
        if ($this->solde < $montant) {
            throw new \Exception("Solde insuffisant pour débiter {$montant}.");
        }

        $this->decrement('solde', $montant);

        return $this->transactions()->create([
            'montant' => $montant,
            'type' => 'debit',
            'description' => $description,
        ]);
    }
}
