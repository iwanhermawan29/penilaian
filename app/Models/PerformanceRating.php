<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformanceRating extends Model
{
    protected $fillable = [
        'employee_id',
        'rated_by',
        'rated_at',
        'overall_score',
        'notes',
        'approve_direktur',
    ];

    protected $casts = [
        'approve_direktur'   => 'boolean',  // ← agar true/false
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function rater()
    {
        return $this->belongsTo(User::class, 'rated_by');
    }

    public function competencies()
    {
        return $this->belongsToMany(
            Competency::class,
            'rating_competency'
        )->withPivot('score')
            ->withTimestamps();
    }
}
