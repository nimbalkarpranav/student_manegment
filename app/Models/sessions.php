<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sessions extends Model
{
    use HasFactory;

    protected $table='session';
protected $fillable = [
    'section_id', 'titel', 'type', 'video', 'pdf', 'task', 'exam', 'locked', "exam_id",
];

    public function section()
{
    return $this->belongsTo(Section::class, 'section_id');
}
    public function uploadedPdfs()
    {
        return $this->hasMany(UploadedPdf::class, 'session_id');
    }

    public function uploads()
{
    return $this->hasMany(\App\Models\UploadedPdf::class, 'session_id');
}
public function progress()
{
    return $this->hasMany(SessionProgress::class, 'session_id');
}


}
