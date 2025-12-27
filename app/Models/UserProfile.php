<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id', 'age', 'weight', 'goal', 'experience', 'days_available'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
