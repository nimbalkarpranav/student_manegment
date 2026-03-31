<?php
namespace App\Http\Controllers;

use App\Models\corse;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Subject;
use App\Models\Section;
use App\Models\Lesson;
use Auth;

class LessonController extends Controller
{
    public function create()
    {
        return view('pages.lessons.create', [
            'courses' => corse::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'lesson_type' => 'required',
            'course_id' => 'required|integer',
            'subject_id' => 'required|integer',
            'section_id' => 'required|integer',
        ]);

        $data = $request->all();

        // Handle uploads
        if($request->hasFile('video_file')){
            $data['video_file'] = $request->file('video_file')->store('videos','public');
        }
        if($request->hasFile('pdf_file')){
            $data['pdf_file'] = $request->file( 'pdf_file')->store('pdfs','public');
        }
        if($request->hasFile('exam_file')){
            $data['exam_file'] = $request->file('exam_file')->store('exams','public');
        }
          
        $data['is_free'] = $request->is_free ?? 0;
        $data['created_by'] = Auth::id() ?? 1;
        $data['order_no'] = $request->order_no ?? 0;

        Lesson::create($data);

        return redirect()->back()->with('success','Lesson Created Successfully!');
    }

    // AJAX: get subjects by course
 public function getSubjects($course_id)
{
    $subjects = Subject::where('course_id', $course_id)->get();
    return response()->json($subjects);
}

    // AJAX: get sections by subject
    public function getSections($subject_id)
    {
        $sections = Section::where('sub_id', $subject_id)->get();
        return response()->json($sections);
    }
}
