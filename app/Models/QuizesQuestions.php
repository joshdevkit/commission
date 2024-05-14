<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizesQuestions extends Model
{
    use HasFactory;
    protected $table = 'quiz_questions';
    protected $fillable = [
        'quiz_id',
        'question',
        'opt1',
        'opt2',
        'opt3',
        'opt4',
        'answer_key',
    ];
}
