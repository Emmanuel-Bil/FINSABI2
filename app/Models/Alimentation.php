<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alimentation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'zone_id',
        'montant_initial',
        'montant_restant',
        'description',
        'operation_type_id'
    ];

    /**
     * Relations
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    /**
     * Débiter une alimentation lors d'une cotisation
     * Gestion FIFO (First In, First Out) pour plusieurs lignes d'alimentation
     */
    public static function debiterAlimentation($zoneId, $montant)
    {
        // 🔹 Étape 1 : Vérifier le solde total disponible
        $soldeTotal = self::where('zone_id', $zoneId)
            ->sum('montant_restant');

        if ($soldeTotal < $montant) {
            throw new \Exception("Solde insuffisant : {$soldeTotal} disponible, {$montant} demandé.");
        }

        // 🔹 Étape 2 : Récupérer toutes les lignes avec du solde restant (ordre ancien -> nouveau)
        $alimentations = self::where('zone_id', $zoneId)
            ->where('montant_restant', '>', 0)
            ->orderBy('created_at', 'asc')
            ->get();

        $reste = $montant;

        // 🔹 Étape 3 : Débiter en FIFO
        foreach ($alimentations as $ligne) {
            if ($reste <= 0) break;

            if ($ligne->montant_restant >= $reste) {
                // Cette ligne peut couvrir tout le montant restant
                $ligne->decrement('montant_restant', $reste);
                $reste = 0;
            } else {
                // Cette ligne est entièrement consommée
                $reste -= $ligne->montant_restant;
                $ligne->update(['montant_restant' => 0]);
            }
        }

        return true;
    }

    

}
