<?php

namespace App\Imports;

use App\Models\Municipality;
use App\Models\Barangay;
use App\Models\Position;
use App\Models\Candidate;
use App\Models\Result;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ResultsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $municipality = Municipality::firstOrCreate(['name' => $row['municipality']]);
        $barangay = Barangay::firstOrCreate([
            'name' => $row['barangay'],
            'municipality_id' => $municipality->id
        ]);
        $position = Position::firstOrCreate(['name' => $row['position']]);
        $candidate = Candidate::firstOrCreate([
            'name' => $row['candidate'],
            'position_id' => $position->id
        ]);

        return new Result([
            'municipality_id' => $municipality->id,
            'barangay_id' => $barangay->id,
            'position_id' => $position->id,
            'candidate_id' => $candidate->id,
            'votes' => $row['votes'],
        ]);
    }
}