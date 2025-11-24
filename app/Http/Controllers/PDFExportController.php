<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Mouvement;
use Carbon\Carbon;

class PDFExportController extends Controller
{
    //
    public function export(Request $request)
    {
        $week = $request->input('week') ?? now()->format('Y-\WW');
        $start = Carbon::parse($week)->startOfWeek();
        $end = Carbon::parse($week)->endOfWeek();

        $query = Mouvement::with('article', 'employe.boutique')
            ->whereBetween('date', [$start, $end]);

        if ($request->filled('boutique_id')) {
            $query->whereHas('employe', fn($q) => $q->where('boutique_id', $request->boutique_id));
        }

        if ($request->filled('employe_id')) {
            $query->where('employe_id', $request->employe_id);
        }

        $mouvements = $query->get();

        $pdf = Pdf::loadView('exports.dashboard_pdf', compact('mouvements', 'week'));
        return $pdf->download('dashboard_' . $week . '.pdf');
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
        $mouvements = $this->applyFilters($q, $request)->get();

        $pdf = Pdf::loadView('mouvements.report_pdf', compact('mouvements'));
        return $pdf->download('mouvements.pdf');
    }
}
