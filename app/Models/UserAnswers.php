<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAnswers extends Model
{
    use HasFactory;
    protected $table = 'user_answers';

    protected $fillable = [
        'user_id',
        'quiz_id',
        'question_id',
        'answer',
    ];


}
