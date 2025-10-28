<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyData extends Model
{
    use HasFactory;

    protected $fillable = [
        'swimmer_id',
        'date',
        'session_type',
        'session_volume',
        'session_rpe',
        'training_load',
        'sleep_quality',
        'fatigue_level',
        'pain_level',
        'stress_level',
        'mood_level',
        'coach_notes',
        'swimmer_notes'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function swimmer()
    {
        return $this->belongsTo(Swimmer::class);
    }
}