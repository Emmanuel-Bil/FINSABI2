<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
 use App\Models\Pays;

class PaysController extends Controller
{
   
    public function index()
    {
        $pays = Pays::all();
        return view('pays.index', compact('pays'));
    }

    public function create()
    {
        return view('pays.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'code' => 'required|unique:pays',
            'indicatif' => 'required',
        ]);

        Pays::create($request->all());
        return redirect()->route('pays.index')->with('success', 'Pays ajouté.');
    }

    public function edit(Pays $pay)
    {
        return view('pays.edit', compact('pay'));
    }

    public function update(Request $request, Pays $pay)
    {
        $request->validate([
            'nom' => 'required',
            'code' => 'required|unique:pays,code,' . $pay->id,
            'indicatif' => 'required',
        ]);

        $pay->update($request->all());
        return redirect()->route('pays.index')->with('success', 'Pays mis à jour.');
    }

    public function destroy(Pays $pay)
    {
        $pay->delete();
        return redirect()->route('pays.index')->with('success', 'Pays supprimé.');
    }

    
}   
