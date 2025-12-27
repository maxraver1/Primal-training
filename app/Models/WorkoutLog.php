<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutLog extends Model
{
    protected $fillable = [
        'session_id', 'exercise_id', 'set_number', 'weight', 'reps'
    ];

    public function session()
    {
        return $this->belongsTo(WorkoutSession::class, 'session_id');
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }
}
