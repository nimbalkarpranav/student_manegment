<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionProgress extends Model
{
    protected $table = 'progress_tracking';

    protected $fillable = [
        'user_id',
        'section_id',
        'session_id',
        'video_done',
        'pdf_viewed',
        'task_uploaded',
        'exam_done',
        'total_progress',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function session()
    {
        return $this->belongsTo(sessions::class);
    }
}
