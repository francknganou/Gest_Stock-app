<?php

namespace App\Exports;

use App\Mouvement;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Mouvement;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Carbon\Carbon;


class MouvementsExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Mouvement::all();
    }
}

class MouvementsExport implements FromView
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $week = $this->request->input('week') ?? now()->format('Y-\WW');
        $start = Carbon::parse($week)->startOfWeek();
        $end = Carbon::parse($week)->endOfWeek();

        $query = Mouvement::with('article', 'employe.boutique')
            ->whereBetween('date', [$start, $end]);

        if ($this->request->filled('boutique_id')) {
            $query->whereHas('employe', fn($q) => $q->where('boutique_id', $this->request->boutique_id));
        }

        if ($this->request->filled('employe_id')) {
            $query->where('employe_id', $this->request->employe_id);
        }

        $mouvements = $query->get();

        return view('exports.mouvements_excel', compact('mouvements'));
    }
}
