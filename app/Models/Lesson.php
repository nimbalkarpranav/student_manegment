<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $table = 'lessons';
    protected $fillable = [
        'title','lesson_type','video_url','video_file','pdf_file','exam_file','task_details',
        'course_id','subject_id','section_id','duration','is_free','order_no','created_by'
    ];
}
