<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OperationType;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\MiseCycle;


class OperationTypeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('q');

        $query = OperationType::query();

        if ($search) {
            $query->where('libelle', 'like', "%$search%");
        }

        $results = $query->select('id', 'libelle')
                         ->orderBy('libelle')
                         ->limit(20)
                         ->get();

        return response()->json(
            $results->map(function ($item) {
                return [
                    'id' => $item->id,
                    'text' => $item->libelle
                ];
            })
        );
    }
}
