<?php

namespace Database\Seeders;

use App\Models\Position;
use App\Models\Candidate;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CandidatePositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = [ 'Governor', 'Vice Governor', 'Member, House of Representatives', 'Member, Sangguniang Panlalawigan' ];

        $governorCandidates = [
            'HAMOR, BOBOY (NPC)', 'SO, CATTLEYA (PDP)', 'ZUNIGA, ERWIN (RP)'
        ];

        $viceGovernorCandidates = [
            'DIONEDA, RYAN (IND)', 'ESCUDERO, JUN (NPC)', 'LAROSA, WILLY(RP)'
        ];

        $representativeCandidates = [
            'ESCUDERO, KRUNI (PFP)', 'FORTES, WOWO (NPC)', 'GABALIES, TOTIE (IND)' , 'HOLASO, JACK (IND)', 'LOPEZ, NONO (IND)'
        ];

        $spCandidates = [
            'ALINDOGAN, BOBOT (PRP)',	'AÑONUEVO, ROLAND (NPC)',	'DOMA, BOYTEE (NPC)','ERLANO, TON (PRP)', 'ESCANDOR, BRYAN (PRP)',	'GLIPO, JUN (IND)',	'GRAFIL, JOSE (IND)',	'HADAP, RENE (IND)',	'LAGUNA, BOBOT (PRP)',	'LIM, CHRISTIAN (NPC)',	'ONG, JUN (NPC)', 'ORO, DAMA (PRP)', 'ROBLES, RAMIL (NPC)'
        ];

        foreach ($positions as $index => $positionName) {
            $position = Position::create(['name' => $positionName]);

            $candidatesList = [];
            switch ($positionName) {
                case 'Governor':
                    $candidatesList = $governorCandidates;
                    break;
                case 'Vice Governor':
                    $candidatesList = $viceGovernorCandidates;
                    break;
                case 'Member, House of Representatives':
                    $candidatesList = $representativeCandidates;
                    break;
                case 'Member, Sangguniang Panlalawigan':
                    $candidatesList = $spCandidates;
                    break;
            }

            foreach ($candidatesList as $candidateName) {
                Candidate::create([
                    'name' => $candidateName,
                    'position_id' => $position->id,
                ]);
            }
        }

        
    }
}