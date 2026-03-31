<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'section_id', 'title', 'duration_minutes',
        'total_marks', 'pass_marks', 'status'
    ];

   public function section()
    {
        return $this->belongsTo(Section::class);
    }

    // THIS IS IMPORTANT – link questions
    public function questions()
    {
        return $this->hasMany(ExamQuestion::class);
    }


}
