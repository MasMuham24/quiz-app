<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'category', 'schedule', 'time_start', 'time_end', 'random_type', 'password',
    ];

    public function questions()
    {
        return $this->hasMany(Questions::class);
    }
    
    public function participants()
    {
        return $this->hasMany(user_quizzes::class);
    }
}
