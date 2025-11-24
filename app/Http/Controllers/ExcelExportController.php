<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MouvementsExport;
use App\Models\Mouvement;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExcelExportController extends Controller
{
    //
    public function export(Request $request)
    {
        return Excel::download(new MouvementsExport($request), 'mouvements.xlsx');
    }

    private function applyFilters($q, \Illuminate\Http\Request $request) {
        if ($from = $request->query('from'))        $q->whereDate('date','>=',$from);
        if ($to   = $request->query('to'))          $q->whereDate('date','<=',$to);
        if ($t    = $request->query('type'))        $q->where('type',$t);
        if ($b    = $request->query('boutique_id')) $q->where('boutique_id',$b);
        if ($m    = $request->query('magasin_id'))  $q->where('magasin_id',$m);
        if ($e    = $request->query('employe_id'))  $q->where('employe_id',$e);
        if ($a    = $request->query('article_id'))  $q->where('article_id',$a);
        return $q;
    }

    public function mouvements(Request $request)
    {

        $user = auth()->user();
        $q = Mouvement::with(['article','boutique','magasin','user'])->orderBy('date','desc');

        if (method_exists($user, 'isComptable') && $user->isComptable()) {
            abort(403, 'Les comptables ne peuvent pas exporter des rapports.');
        }

        if (method_exists($user, 'isEmploye') && $user->isEmploye()) {
            $boutiqueId = optional($user->employe)->boutique_id;
            $empId = optional($user->employe)->id;

            // Forcer le périmètre : sa boutique + ses propres mouvements
            $q->where('boutique_id', $boutiqueId)
            ->where(function($qq) use ($user, $empId) {
                $qq->where('user_id', $user->id);
                if ($empId) {
                    $qq->orWhere('employe_id', $empId);
                }
            });

            // On ignore volontairement un éventuel ?boutique_id= ou ?user_id= passé dans l’URL
        } else {
            // Admin : filtres normaux possibles (from/to/type/boutique_id/magasin_id/user_id…)
        }
        $rows = $this->applyFilters($q, $request)->get()->map(function ($m) {
            return [
                'ID'       => $m->id,
                'Date'     => optional($m->date)->format('Y-m-d H:i'),
                'Type'     => $m->type,
                'Article'  => optional($m->article)->designation ?? optional($m->article)->nom ?? ('#'.$m->article_id),
                'Quantité' => $m->quantite,
                'Boutique' => optional($m->boutique)->nom ?? '',
                'Magasin'  => optional($m->magasin)->nom ?? '',
                'User'     => optional($m->user)->name ?? '',
            ];
        });

        $export = new class($rows) implements FromCollection, WithHeadings {
            private $rows;
            public function __construct($rows){ $this->rows = $rows; }
            public function collection(){ return collect($this->rows); }
            public function headings(): array { return ['ID','Date','Type','Article','Quantité','Boutique','Magasin','User']; }
        };

        return Excel::download($export, 'mouvements.xlsx');
    }
}
