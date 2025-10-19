<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Cotisation;
use App\Models\Zone;
use Illuminate\Support\Facades\DB;

class CommissionController extends Controller
{
    // 📄 Vue détaillée des cotisations avec commissions
    public function detail(Request $request)
    {
        $query = Cotisation::with(['souscription.tontine.zone', 'commercial'])
            ->where('commission', '>', 0);

        // 🔍 Filtres
        if ($request->filled('zone_id')) {
            $query->whereHas('souscription.tontine.zone', function ($q) use ($request) {
                $q->where('id', $request->zone_id);
            });
        }

        if ($request->filled('commercial_id')) {
            $query->where('commercial_id', $request->commercial_id);
        }

        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $query->whereBetween('date_cotisation', [$request->date_debut, $request->date_fin]);
        }

        $cotisations = $query->orderBy('date_cotisation', 'desc')->paginate(30);

        $zones = auth()->user()->zones ?? Zone::all();
        $commerciaux = User::whereIn('id', Cotisation::distinct()->pluck('commercial_id'))->get();

        return view('commissions.index', compact('cotisations', 'zones', 'commerciaux'));
    }

    // 📊 Vue agrégée par commercial (statistiques)
    public function resume(Request $request)
    {
        $query = Cotisation::with(['souscription.tontine.zone', 'commercial']);

        if ($request->filled('zone_id')) {
            $query->whereHas('souscription.tontine.zone', function ($q) use ($request) {
                $q->where('id', $request->zone_id);
            });
        }

        if ($request->filled('commercial_id')) {
            $query->where('commercial_id', $request->commercial_id);
        }

        if ($request->filled('mois')) {
            $query->whereMonth('date_cotisation', substr($request->mois, 5, 2))
                  ->whereYear('date_cotisation', substr($request->mois, 0, 4));
        }

        $stats = $query
            ->selectRaw('commercial_id, SUM(commission) as total_commission, COUNT(*) as nombre_cotisations')
            ->groupBy('commercial_id')
            ->with('commercial')
            ->get();

        $zones = auth()->user()->zones ?? Zone::all();
        $commerciaux = User::whereIn('id', Cotisation::distinct()->pluck('commercial_id'))->get();

        return view('commissions.index2', compact('stats', 'zones', 'commerciaux'));
    }
}
