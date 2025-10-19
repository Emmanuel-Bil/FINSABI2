<?php

namespace App\Http\Controllers;

use App\Models\OperationType;
use App\Models\OperationTypeLine;
use App\Models\CompteComptable;
use Illuminate\Http\Request;

class OperationTypeLineController extends Controller
{
    public function index()
    {
        $types = OperationType::all();
        return view('admin.operation_lines.index', compact('types'));
    }

    public function edit(OperationType $type)
    {
        $lignes = $type->lignes()->with('compteComptable')->get();
        $comptes = CompteComptable::all();
        return view('admin.operation_lines.edit', compact('type', 'lignes', 'comptes'));
    }

    public function update(Request $request, OperationType $type)
    {
        $request->validate([
            'lignes' => 'required|array',
            'lignes.*.compte_comptable_id' => 'required|exists:compte_comptables,id',
            'lignes.*.sens' => 'required|in:D,C',
            'lignes.*.source_montant' => 'required|string|max:50',
            'lignes.*.pourcentage' => 'nullable|numeric|min:0|max:100',
        ]);

        $type->lignes()->delete(); // On recrée tout pour simplifier

        foreach ($request->lignes as $ligne) {
            $type->lignes()->create($ligne);
        }

        return redirect()->route('operation-lines.index')->with('success', '✅ Lignes mises à jour.');
    }
}
