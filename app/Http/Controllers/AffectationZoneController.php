<?php

namespace App\Http\Controllers;


use App\Models\User;
use App\Models\Zone;
use Illuminate\Http\Request;

class AffectationZoneController extends Controller
{
   /* public function index()
    {
        // ✅ Utilise la méthode role() fournie par Spatie (et pas where('role', ...))
        $commerciaux = User::role('commercial')->with('zones')->get();
        $zones = Zone::all();

        return view('affectations.index', compact('commerciaux', 'zones'));
    }*/

    public function store(Request $request, User $user)
    {
        $request->validate([
            'zones' => 'array',
            'zones.*' => 'exists:zones,id',
        ]);

        $user->zones()->sync($request->zones);

        return back()->with('success', '✅ Zones affectées au commercial avec succès.');
    }



    public function index(Request $request)
    {
        if ($request->has('user')) {
            $commerciaux = User::where('id', $request->user)->with('zones')->get();
        } else {
            $commerciaux = User::role('commercial')->with('zones')->get();
        }

        $zones = Zone::all();
        return view('affectations.index', compact('commerciaux', 'zones'));
    }

    public function edit(User $user)
    {
        $zones = Zone::all();
        return view('affectations.edit', compact('user', 'zones'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'zones' => 'array',
            'zones.*' => 'exists:zones,id',
        ]);

        $user->zones()->sync($request->zones);

        return redirect()->route('zones.repartition')->with('success', '✅ Zones affectées avec succès.');
    }

    public function repartition()
    {
        $users = User::with(['roles', 'zones'])->get();

        return view('affectations.repartition', compact('users'));
    }


    

}
