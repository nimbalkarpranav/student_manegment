<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\section;
use App\Models\SessionProgress;
use App\Models\sessions;
use App\Models\UploadedPdf;
use Illuminate\Http\Request;

class Session extends Controller
{
    /**
     * Display a listing of the resource.
     */

public function index(Request $request)
{
    $section_id = $request->query('section_id');

    if ($section_id) {
        $sessions = sessions::where('section_id', $section_id)->get();
    } else {
        $sessions = sessions::all();
    }

    return view('pages.session.index', compact('sessions'));
}


    /**
     * Show the form for creating a new resource.
     */
public function create($section_id = null)
{
    $sections = section::all();
      $exams = Exam::all();
    return view('pages.session.create', compact('sections', 'section_id','exams'));
}



    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $request->validate([
        'section_id' => 'required|exists:section,id',
        'titel'      => 'required|string',
        'type'       => 'required|string',

        'video'  => 'nullable|string|url',
        'pdf'    => 'nullable|file|mimes:pdf',
        'task'   => 'nullable|file',

        // 🔑 IMPORTANT: exam_id instead of exam file
        'exam_id' => 'nullable|exists:exams,id',
    ]);

    $data = [
        'section_id' => $request->section_id,
        'titel'      => $request->titel,
        'type'       => $request->type,
        'video'      => $request->video,
        'exam_id'    => $request->exam_id, // ✅ save relation
    ];

    if ($request->hasFile('pdf')) {
        $data['pdf'] = $request->file('pdf')->store('pdf', 'public');
    }

    if ($request->hasFile('task')) {
        $data['task'] = $request->file('task')->store('task', 'public');
    }

    // ❌ REMOVE THIS COMPLETELY
    // if ($request->hasFile('exam')) {
    //     $data['exam'] = $request->file('exam')->store('exam', 'public');
    // }

    Sessions::create($data);

    return redirect()
        ->route('session.index')
        ->with('success', 'Session created successfully.');
}



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(sessions $session)
    {
        return view('pages.session.edit',compact('session'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, sessions $session)
{
    $request->validate([
        'titel' => 'required|string|max:255',
        'type' => 'required|string|max:255',
        'video' => 'nullable|string|url',
        'pdf' => 'nullable|file|mimes:pdf|max:2048',
        'task' => 'nullable|string',
        'exam' => 'nullable|string',
    ]);

    $session->titel = $request->titel;
    $session->type = $request->type;
    $session->video = $request->video;
    $session->task = $request->task;
    $session->exam = $request->exam;

    if ($request->hasFile('pdf')) {
        $session->pdf = $request->file('pdf')->store('pdf', 'public');
    }

    $session->save();

    return redirect()
        ->route('session.index')
        ->with('success', 'Session updated successfully.');
}



    /**
     * Remove the specified resource from storage.
     */
public function destroy(Sessions $session)
{
    // Delete related progress first
    \DB::table('progress_tracking')->where('session_id', $session->id)->delete();

    // Then delete session
    $session->delete();

    return redirect()->route('session.index')
        ->with('success', 'Session deleted successfully.');
}






// public function getSessionsBySection($section_id)
// {
//     $user = auth()->user();
//     if (!$user) return response()->json(['success'=>false,'message'=>'Unauthorized'],401);

//     $sessions = sessions::where('section_id', $section_id)
//         ->orderBy('id','ASC')->get();

//     if ($sessions->isEmpty()) {
//         return response()->json(['success'=>true,'sessions'=>[]]);
//     }

//     // attach progress and locked flag
//     foreach ($sessions as $index => $s) {
//         $prog = SessionProgress::where('session_id', $s->id)
//                 ->where('user_id', $user->id)
//                 ->first();

//         $s->progress = $prog ? $prog->total_progress : 0;
//         $s->video_done = $prog ? (bool)$prog->video_done : false;
//         $s->pdf_viewed = $prog ? (bool)$prog->pdf_viewed : false;
//         $s->task_uploaded = $prog ? (bool)$prog->task_uploaded : false;
//         $s->exam_done = $prog ? (bool)$prog->exam_done : false;

//         if ($index == 0) {
//             $s->locked = false;
//             continue;
//         }

//         // previous session must be completed (100%) to unlock
//         $prev = $sessions[$index - 1];
//         $prevProg = SessionProgress::where('session_id', $prev->id)->where('user_id', $user->id)->first();
//         $s->locked = $prevProg && $prevProg->total_progress == 100 ? false : true;
//     }

//     return response()->json(['success'=>true,'sessions'=>$sessions]);
// }














public function getSessionsBySection($section_id)
{
    $user = auth()->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    $sessions = Sessions::where('section_id', $section_id)
        ->orderBy('id', 'ASC')
        ->get();

    if ($sessions->isEmpty()) {
        return response()->json([
            'success' => true,
            'sessions' => [],
        ]);
    }

    // First session always unlocked
    $sessions[0]->locked = false;

    for ($i = 1; $i < $sessions->count(); $i++) {

        $prevSessionId = $sessions[$i - 1]->id;

        // Unlock next session ONLY if admin approved previous PDF
        $approvedPrev = UploadedPdf::where('session_id', $prevSessionId)
            ->where('user_id', $user->id)
            ->where('approved', true)
            ->exists();

        $sessions[$i]->locked = $approvedPrev ? false : true;
    }

    // ✅ Clean response for Flutter
    $data = $sessions->map(function ($s) {
        return [
            'id' => $s->id,
            'titel' => $s->titel,
            'type' => $s->type,
            'video' => $s->video,
            'pdf' => $s->pdf,
            'task' => $s->task,

            // 🔑 THIS IS MOST IMPORTANT
            'exam_id' => $s->exam_id,

            'locked' => $s->locked,
        ];
    });

    return response()->json([
        'success' => true,
        'sessions' => $data,
    ]);
}



public function checkProgress($courseId, $sectionId, $userId)
{
    // Total sessions
    $totalSessions = Session::where('course_id', $courseId)
        ->where('section_id', $sectionId)
        ->count();

    // Completed sessions by student (video/pdf uploaded)
    $completed = Session::where('course_id', $courseId)
        ->where('section_id', $sectionId)
        ->where('user_id', $userId)
        ->where('is_completed', 1)
        ->count();

    return response()->json([
        "total" => $totalSessions,
        "completed" => $completed,
        "status" => $completed == $totalSessions ? "completed" : "pending"
    ]);
}



}
