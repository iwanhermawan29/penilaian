<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'nip',
        'division_id',
        'position',
        'joined_at',
    ];

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    // public function ratings()
    // {
    //     return $this->hasMany(PerformanceRating::class);
    // }
}
