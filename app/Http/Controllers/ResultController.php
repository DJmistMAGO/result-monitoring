<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Barangay;
use App\Models\Position;
use App\Models\Candidate;
use App\Models\Municipality;
use Illuminate\Http\Request;
use App\Imports\ResultsImport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class ResultController extends Controller
{
    public function index()
    {
        $municipalities = Municipality::with('barangays')->get();

        $barangays  = Barangay::all();
        $positions  = Position::all();
        $candidates = Candidate::all();

        $barangayData = $municipalities->mapWithKeys(function ($m) {
            return [$m->id => $m->barangays->pluck('name', 'id')];
        });

    return view('results.index', compact('municipalities', 'barangays', 'positions', 'candidates', 'barangayData'));
}

    public function create()
    {
        $municipalities = Municipality::with('barangays')->get();
        $positions = Position::all();
        $candidates = Candidate::all();
        return view('results.create', compact('municipalities', 'positions', 'candidates'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'municipality_id' => 'required',
            'barangay_id' => 'required',
            'candidate_id' => 'required',
            'position_id' => 'required',
            'votes' => 'required|integer|min:0',
        ]);

        Result::updateOrCreate(
            [
                'municipality_id' => $request->municipality_id,
                'barangay_id' => $request->barangay_id,
                'candidate_id' => $request->candidate_id,
                'position_id' => $request->position_id,
            ],
            ['votes' => $request->votes]
        );

        return back()->with('success', 'Result saved successfully!');
    }

    public function fetch()
    {
        try {
            $results = Result::with(['municipality', 'barangay', 'position', 'candidate'])->get();

            // Make sure it returns a JSON array (not wrapped in view or anything)
            return response()->json($results);
        } catch (\Exception $e) {
            // Return the error so you can see it in browser console for debugging
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:5120'
        ]);

        $file = $request->file('file');
        $handle = fopen($file, 'r');

        // Skip header row
        fgetcsv($handle);

        DB::beginTransaction();

        try {
            $rowNumber = 1;

            while (($data = fgetcsv($handle)) !== false) {
                $rowNumber++;

                if (count($data) < 5) {
                    Log::warning("Row {$rowNumber} skipped: insufficient columns.", $data);
                    continue;
                }

                [$municipalityName, $barangayName, $positionName, $candidateName, $resultCount] = $data;

                // Normalize strings (trim, lowercase, remove dots)
                $normalize = fn($str) => trim(strtolower(str_replace('.', '', $str)));

                $municipalityName = $normalize($municipalityName);
                $barangayName = $normalize($barangayName);
                $positionName = $normalize($positionName);
                $candidateName = $normalize($candidateName);

                $resultCount = (int)str_replace(',', '', $resultCount);

                // Find Municipality by name (case-insensitive)
                $municipality = Municipality::whereRaw(
                    'REPLACE(LOWER(name), ".", "") = ?',
                    [$municipalityName]
                )->first();

                if (!$municipality) {
                    Log::warning("Row {$rowNumber}: Municipality not found - {$municipalityName}");
                    continue;
                }

                // Find Barangay under Municipality
                $barangay = Barangay::where('municipality_id', $municipality->id)
                    ->whereRaw('REPLACE(LOWER(name), ".", "") = ?', [$barangayName])
                    ->first();

                if (!$barangay) {
                    Log::warning("Row {$rowNumber}: Barangay not found - {$barangayName}");
                    continue;
                }

                // Find Position
                $position = Position::whereRaw('REPLACE(LOWER(name), ".", "") = ?', [$positionName])->first();
                if (!$position) {
                    Log::warning("Row {$rowNumber}: Position not found - {$positionName}");
                    continue;
                }

                // Find Candidate under that position
                $cleanCandidate = preg_replace('/\s*\(.*?\)\s*/', '', $candidateName); // Remove (NPC) etc.

                $candidate = Candidate::where('position_id', $position->id)
                    ->whereRaw("LOWER(REPLACE(REPLACE(name, ' ', ''), '.', '')) LIKE ?", [
                        '%' . str_replace([' ', '.'], '', strtolower($cleanCandidate)) . '%'
                    ])
                    ->first();

                if (!$candidate) {
                    Log::warning("Row {$rowNumber}: Candidate not found - {$candidateName}");
                    continue;
                }

                // Store or update Result
                Result::updateOrCreate(
                    [
                        'municipality_id' => $municipality->id,
                        'barangay_id' => $barangay->id,
                        'position_id' => $position->id,
                        'candidate_id' => $candidate->id,
                    ],
                    [
                        'votes' => $resultCount
                    ]
                );
            }

            fclose($handle);
            DB::commit();

            return back()->with('success', 'Election results uploaded successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Upload failed: ' . $e->getMessage());
            return back()->with('error', 'Upload failed: ' . $e->getMessage());
        }
    }

    public function import()
    {
        return view('results.upload');
    }
}