<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    protected $fillable = ['name', 'position_id'];

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    public function barangays()
    {
        return $this->belongsToMany(Barangay::class, 'results');
    }

    
}