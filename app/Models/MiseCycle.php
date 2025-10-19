<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MiseCycle extends Model

{
    protected $table = 'mises_cycle';
    protected $fillable = ['souscription_id', 'cycle_id', 'mise','operation_type_id'];

    public function souscription()
    {
        return $this->belongsTo(Souscription::class);
    }

    public function cycle()
    {
        return $this->belongsTo(CycleTontine::class, 'cycle_id');
    }
}
