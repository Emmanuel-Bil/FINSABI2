<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CompteComptable;
use Illuminate\Http\Request;

class CompteComptableController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('q', '');

        $comptes = \App\Models\CompteComptable::query()
            ->when($search, function($query, $search) {
                $query->where('numero', 'like', "%{$search}%")
                    ->orWhere('libelle', 'like', "%{$search}%");
            })
            ->limit(20)
            ->get();

        return $comptes->map(function ($c) {
            return [
                'id' => $c->id,
                'text' => $c->numero . ' - ' . $c->libelle, // <-- format voulu
            ];
        });
    }

}



