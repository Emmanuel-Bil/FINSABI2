<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CompteComptable;


class ConfigurationComptable extends Model
{
    use HasFactory;

    protected $table = 'configuration_comptable';

    protected $fillable = [
        'operation_type_id',
        'sens',
        'compte_comptable_id',
        'journal_id',
        'formule',
        'description',
        'actif',
    ];

    // Relations
    public function operationType()
    {
        return $this->belongsTo(OperationType::class);
    }

    public function compteComptable()
    {
        return $this->belongsTo(CompteComptable::class);
    }

    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }
}
