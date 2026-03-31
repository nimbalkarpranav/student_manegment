<?php

namespace App\Http\Controllers;

use App\Models\Indrolements;
use App\Models\subject;
use App\Models\teacher;
use Hash;
use Illuminate\Http\Request;

class teacherController extends Controller
{
    public function index()
    {
        $teachers = teacher::all();
        return view('pages.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('pages.teachers.create');
    }

    public function store(Request $request)
    {
        teacher::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'mobile'=>$request->mobile,
            'password'=>Hash::make($request->password),
        ]);

        return redirect()->route('teachers.index');
    }

    public function assignForm($id)
    {
        $teacher = teacher::findOrFail($id);
        $subjects = subject::where('status',1)->get();

        return view('pages.teachers.assign-subjects',compact('teacher','subjects'));
    }

    public function assign(Request $request,$id)
    {
        $teacher = teacher::findOrFail($id);
        $teacher->subjects()->sync($request->subject_ids);

        return redirect()->route('teachers.index');
    }



        public function dashboard()
    {
        // Current logged-in teacher
        $teacher = Teacher::find(session('login_id'));

        // Get subjects and enrolled students
        $subjects = $teacher->subjects()->with(['course', 'course.enrollments.student'])->get();

        return view('teacher.dashboard', compact('teacher', 'subjects'));
    }

    // Optional routes for notes, videos, exams
    public function addNotes($subject_id)
    {
        // Logic to add notes for this subject
        return view('teacher.subjects.notes', compact('subject_id'));
    }

    public function addVideo($subject_id)
    {
        // Logic to add videos for this subject
        return view('teacher.subjects.video', compact('subject_id'));
    }

    public function createExam($subject_id)
    {
        // Logic to create exam for this subject
        return view('teacher.subjects.exam', compact('subject_id'));
    }



    public function teacherStudents()
{
    $teacher = Teacher::find(session('login_id'));

    $subjects = $teacher->subjects()
        ->with(['course.enrollments.student'])
        ->get();

    return view('pages.teachers.student', compact('subjects'));
}


public function subjectStudents($subject_id)
{
    $subject = Subject::findOrFail($subject_id);

    $students = Indrolements::where('cores_id', $subject->course_id)
        ->with('student')
        ->get();

    return view('pages.teachers.student', compact('subjects','students'));
}


}
