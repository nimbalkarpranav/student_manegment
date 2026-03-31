<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamAttempt extends Model
{
    protected $fillable = [
        'exam_id','student_id','score','status',
        'started_at','submitted_at'
    ];

    public function answers() {
        return $this->hasMany(ExamAnswer::class);
    }
}
