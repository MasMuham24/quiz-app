<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class user_answers extends Model
{
    use HasFactory;

    protected $fillable = ['user_quiz_id', 'question_id', 'option_id'];

    public function option()
    {
        return $this->belongsTo(options::class); // Mengetahui pilihan apa yang diambil
    }
}
