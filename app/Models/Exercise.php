<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $fillable = [
        'program_id', 'day_number', 'exercise_name', 'sets', 'reps'
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
