<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use App\Models\Barangay;
use App\Models\Position;
use App\Models\Candidate;
use App\Models\Result;

class CsvCollectionImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        // rows[0] = header
        if ($rows->count() === 0) return;
        $header = $rows->first()->map(fn($h) => trim((string)$h))->toArray();
        // build blocks: find indices where header cell looks like a "position"
        // assume first column is "Barangay"
        $blocks = []; // array of ['pos_name'=>..., 'start'=>i, 'end'=>j]
        $i = 1; // start after Barangay col
        while ($i < count($header)) {
            // header[$i] could be "Position" label or "Candidate", detect by pattern:
            $posName = null;
            // If header cell contains "Position" or looks like a position title (no 'candidate' word)
            if (stripos($header[$i], 'position') !== false || stripos($header[$i], 'candidate') === false) {
                // treat this as a position header
                $posName = $header[$i];
                $start = $i + 1;
                // find end: next cell which itself looks like a new position or end of row
                $j = $start;
                while ($j < count($header)) {
                    // if header[$j] seems like a position label, break
                    if (stripos($header[$j], 'position') !== false && $j !== $i) break;
                    // heuristics: if header[$j] contains 'Candidate' or candidate name, continue
                    $j++;
                }
                $end = $j - 1;
                // if no candidate columns (end < start) set end = start
                if ($end < $start) $end = $start;
                $blocks[] = ['pos_name'=>$posName ?: 'Position '.count($blocks)+1, 'start'=>$start, 'end'=>$end];
                $i = $j;
            } else {
                // fallback: if header[$i] contains candidate, assume previous position name missing - create default
                $start = $i;
                $j = $i+1;
                while ($j < count($header) && stripos($header[$j], 'candidate') !== false) $j++;
                $end = $j - 1;
                $blocks[] = ['pos_name'=>'Unknown Position '.count($blocks)+1, 'start'=>$start, 'end'=>$end];
                $i = $j;
            }
        }

        // ensure positions and candidates exist
        foreach ($blocks as $b) {
            $posName = $b['pos_name'] ?: 'Position';
            $position = Position::firstOrCreate(['name'=>$posName]);
            for ($col = $b['start']; $col <= $b['end']; $col++) {
                $candName = $header[$col] ?: 'Candidate '.$col;
                Candidate::firstOrCreate(['name'=>$candName, 'position_id'=>$position->id]);
            }
        }

        // iterate data rows (skip header)
        foreach ($rows->slice(1) as $r) {
            $row = $r->map(fn($c) => trim((string)$c))->toArray();
            if (empty($row[0])) continue; // skip blank
            $barangay = Barangay::firstOrCreate(['name'=>$row[0]]);

            foreach ($blocks as $b) {
                $pos = Position::where('name', $b['pos_name'])->first();
                for ($col = $b['start']; $col <= $b['end']; $col++) {
                    $candName = $header[$col] ?: 'Candidate '.$col;
                    $candidate = Candidate::firstOrCreate(['name'=>$candName, 'position_id'=>$pos->id]);
                    $votesRaw = $row[$col] ?? 0;
                    $votes = is_numeric($votesRaw) ? intval($votesRaw) : intval(preg_replace('/[^0-9]/','',$votesRaw));
                    // upsert result
                    Result::updateOrCreate(
                        ['barangay_id'=>$barangay->id, 'candidate_id'=>$candidate->id],
                        ['votes'=>$votes]
                    );
                }
            }
        }
    }
}

// Controller action to call import
class ResultImportController extends Controller
{
    public function import(Request $request)
    {
        $request->validate(['csv'=>'required|file|mimes:csv,txt']);
        Excel::import(new CsvCollectionImport, $request->file('csv'));
        return back()->with('success','CSV imported.');
    }
}