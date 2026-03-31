<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Indrolements;

class StudentController extends Controller
{
    public function studentsBySubject($subject_id)
    {
        // find subject
        $subject = Subject::findOrFail($subject_id);

        // get students enrolled in this subject's course
        $students = Indrolements::with('users')
            ->where('cores_id', $subject->course_id)
            ->get();

        return view('pages.teachers.student', compact('students','subject'));
    }

    public function students($subjectId)
{
    $subject = Subject::findOrFail($subjectId);

    $students = Indrolements::with('student')
        ->where('cores_id', $subject->course_id)
        ->get();

    return view('pages.teachers.student', compact('students','subject'));
}

}



