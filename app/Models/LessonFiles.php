<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessonFiles extends Model
{
    use HasFactory;

    protected $table = 'lesson_files';

    protected $fillable = [
        'lesson_id',
        'attachment',
    ];


}
