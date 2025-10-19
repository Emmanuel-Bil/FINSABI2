<?php

namespace App\Http\Controllers;

use App\Models\ConfigurationComptable;
use App\Models\CompteComptable;
use Illuminate\Http\Request;

class ConfigurationComptableController extends Controller
{
    /**
     * Liste toutes les configurations
     */
    public function index()
    {
        $configs = ConfigurationComptable::with(['operationType', 'compteComptable', 'journal'])->get();
        return view('configuration_comptable.index', compact('configs'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $comptes = CompteComptable::all();
        return view('configuration_comptable.create', compact('comptes'));
    }

    /**
     * Sauvegarde en base
     */
    public function store(Request $request)
    {
        $request->validate([
            'operation_type_id'   => 'required|exists:operation_types,id',
            'sens'                => 'required|in:DEBIT,CREDIT',
            'compte_comptable_id' => 'required|exists:comptes_comptables,id',
            'journal_id'          => 'required|exists:journaux,id',
            'formule'             => 'nullable|string',
            'description'         => 'nullable|string',
        ]);

        ConfigurationComptable::create($request->all());

        return redirect()->route('configuration_comptable.index')
                         ->with('success', 'Configuration comptable ajoutée avec succès');
    }

    /**
     * Affiche une configuration spécifique
     */
    public function show($id)
    {
        $config = ConfigurationComptable::with(['operationType', 'compteComptable', 'journal'])->findOrFail($id);
        return view('configuration_comptable.show', compact('config'));
    }

    /**
     * Formulaire d’édition
     */
    public function edit($id)
    {
        $config  = ConfigurationComptable::findOrFail($id);
        $comptes = CompteComptable::all();
        return view('configuration_comptable.edit', compact('config', 'comptes'));
    }

    /**
     * Mise à jour en base
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'operation_type_id'   => 'required|exists:operation_types,id',
            'sens'                => 'required|in:DEBIT,CREDIT',
            'compte_comptable_id' => 'required|exists:comptes_comptables,id',
            'journal_id'          => 'required|exists:journaux,id',
            'formule'             => 'nullable|string',
            'description'         => 'nullable|string',
        ]);

        $config = ConfigurationComptable::findOrFail($id);
        $config->update($request->all());

        return redirect()->route('configuration_comptable.index')
                         ->with('success', 'Configuration comptable modifiée avec succès');
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        $config = ConfigurationComptable::findOrFail($id);
        $config->delete();

        return redirect()->route('configuration_comptable.index')
                         ->with('success', 'Configuration comptable supprimée avec succès');
    }
}
