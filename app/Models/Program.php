<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'coach_id', 'name', 'description', 'difficulty', 'focus'
    ];

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function exercises()
    {
        return $this->hasMany(Exercise::class);
    }

    public function assignments()
    {
        return $this->hasMany(ProgramAssignment::class);
    }
}
