<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = [
        'municipality_id', 'barangay_id', 'candidate_id', 'position_id', 'votes'
    ];

    public function municipality() {
        return $this->belongsTo(Municipality::class);
    }

    public function barangay() {
        return $this->belongsTo(Barangay::class);
    }

    public function candidate() {
        return $this->belongsTo(Candidate::class);
    }

    public function position() {
        return $this->belongsTo(Position::class);
    }
}
