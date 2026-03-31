<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\section;
use Illuminate\Http\Request;

class AdminExamController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'section_id' => 'required',
        'title' => 'required',
        'duration_minutes' => 'required|numeric',
        'total_marks' => 'required|numeric',
        'pass_marks' => 'required|numeric'
    ]);

    Exam::create($request->all());

    return redirect('/admin/exams')->with('success', 'Exam created successfully');
}
public function create()
{
    $sections = section::all();
    return view('admin.exams.create', compact('sections'));
}
public function index()
{
    $exams = Exam::with('section')->latest()->get();
    return view('admin.exams.index', compact('exams'));
}

public function storeQuestion(Request $request, Exam $exam)
{
    $request->validate([
        'question' => 'required',
        'option_a' => 'required',
        'option_b' => 'required',
        'option_c' => 'required',
        'option_d' => 'required',
        'correct_option' => 'required'
    ]);

    $exam->questions()->create($request->all());

    return back()->with('success','Question added');
}
public function questions(Exam $exam)
{
    $questions = $exam->questions;
    return view('admin.exams.questions', compact('exam','questions'));
}


}
