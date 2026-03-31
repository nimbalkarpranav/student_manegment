<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherDashboardController extends Controller
{
     public function dashboard()
    {
        $teacher = auth()->guard('teacher')->user();

        if(!$teacher){
            abort(403, 'Unauthorized access');
        }

        $subjects = $teacher->subjects()->with('course')->get();

        return view('pages.teachers.dashboard', compact('subjects'));
    }

    public function students($id)
{
    $teacher = auth()->guard('teacher')->user();

    // teacher subject check security
    $subject = $teacher->subjects()->where('subject.id',$id)->firstOrFail();

    $students = \App\Models\Indrolements::with('student')
        ->where('status','accepted')
        ->whereHas('course', function($q) use ($subject){
            $q->where('id',$subject->course_id);
        })
        ->get();

    return view('pages.teachers.student',compact('students','subject'));
}

}
