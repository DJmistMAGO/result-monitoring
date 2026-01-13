<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use App\Models\Position;

class ResultApiController extends Controller
{
    public function datatable(Request $request)
    {
        // get all distinct candidates ordered by position for columns
        $positions = Position::with('candidates')->orderBy('sort_order')->get();

        // build base query: one row per barangay
        $subselects = [];
        foreach ($positions as $pos) {
            foreach ($pos->candidates as $cand) {
                // safe column alias
                $alias = 'p'. $pos->id . '_c'.$cand->id;
                $subselects[] = "SUM(CASE WHEN results.candidate_id = {$cand->id} THEN results.votes ELSE 0 END) as `{$alias}`";
            }
        }
        $selectSql = implode(", ", $subselects);
        $query = DB::table('barangays')
            ->leftJoin('results', 'barangays.id', '=', 'results.barangay_id')
            ->selectRaw("barangays.id as barangay_id, barangays.name as barangay_name, {$selectSql}")
            ->groupBy('barangays.id', 'barangays.name');

        // apply optional filter
        if ($request->filled('municipality')) {
            $query->where('barangays.municipality', $request->municipality);
        }
        if ($request->filled('barangay')) {
            $query->where('barangays.name', $request->barangay);
        }

        return DataTables::of($query)->toJson();
    }
}
