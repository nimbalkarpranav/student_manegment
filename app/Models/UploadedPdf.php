<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadedPdf extends Model
{
    protected $table = 'uploaded_pdfs';

    protected $fillable = [
        'user_id',
        'course_id',
        'subject_id',
        'section_id',
        'session_id',
        'pdf',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function course()
    {
        return $this->belongsTo(\App\Models\Corse::class, 'course_id');
    }

    public function subject()
    {
        return $this->belongsTo(\App\Models\Subject::class, 'subject_id');
    }

    public function section()
    {
        return $this->belongsTo(\App\Models\Section::class, 'section_id');
    }

    public function session()
    {
        return $this->belongsTo(\App\Models\sessions::class, 'session_id');
    }
    
}
