<?php

// app/Models/Quartier.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quartier extends Model
{
    use HasFactory;
    
    protected $table = 'quartiers';
    protected $fillable = ['nom', 'ville_id'];

    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }

    public function zones()
        {
            return $this->hasMany(Zone::class);
        }


        public function membres()
        {
            return $this->hasMany(Membre::class);
        }
}
