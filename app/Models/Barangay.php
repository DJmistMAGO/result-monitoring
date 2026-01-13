<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barangay extends Model
{
    protected $fillable = ['name', 'municipality_id'];
    public function municipality()
    {
        return $this->belongsTo(Municipality::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    public function candidates()
    {
        return $this->belongsToMany(Candidate::class, 'results');
    }
}