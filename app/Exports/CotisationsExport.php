<?php

namespace App\Exports;

use App\Models\Cotisation;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class CotisationsExport implements FromView
{
    protected $cotisations;
    protected $zone;
    protected $date_debut;
    protected $date_fin;
    protected $total;

    public function __construct($cotisations, $zone, $date_debut, $date_fin, $total)
    {
        $this->cotisations = $cotisations;
        $this->zone = $zone;
        $this->date_debut = $date_debut;
        $this->date_fin = $date_fin;
        $this->total = $total;
    }

    public function view(): View
    {
        return view('cotisations.excel', [
            'cotisations' => $this->cotisations,
            'zone' => $this->zone,
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin,
            'total' => $this->total,
        ]);
    }
}
