<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\ExamQuestion;
use Auth;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function examsBySection($sectionId)
{
    return Exam::where('section_id', $sectionId)
        ->where('status', 1)
        ->get();
}


public function startExam($examId)
{
    $attempt = ExamAttempt::create([
        'exam_id' => $examId,
        'student_id' => auth()->id(),
        'started_at' => now()
    ]);

    return response()->json([
        'success' => true,
        'attempt_id' => $attempt->id
    ]);
}
public function getQuestions($examId)
{
    return ExamQuestion::where('exam_id', $examId)->get();
}

public function submitExam(Request $request, $examId)
{
    // Get the attempt
    $attempt = ExamAttempt::where('exam_id', $examId)
        ->where('student_id', auth()->id())
        ->firstOrFail();

    $exam = Exam::with('questions')->findOrFail($examId);

    $answers = $request->input('answers', []); // Default empty array
    $score = 0;

    foreach ($exam->questions as $question) {
        $qid = $question->id;
        $correctOption = strtolower(trim($question->correct_option));
        $selectedOption = strtolower(trim($answers[$qid] ?? ''));

        // Count score if correct
        if ($selectedOption && $selectedOption === $correctOption) {
            $score += $question->marks ?? 1;
        }

        // Save the answer
        ExamAnswer::updateOrCreate(
            ['exam_attempt_id' => $attempt->id, 'question_id' => $qid],
            ['selected_option' => $selectedOption]
        );
    }

    // Update attempt
    $attempt->update([
        'score' => $score,
        'status' => 'submitted',
        'submitted_at' => now()
    ]);

    return response()->json([
        'score' => $score,
        'pass' => $score >= $exam->pass_marks,
        'total_questions' => $exam->questions->count(),
        'duration' => $exam->duration_minutes
    ]);
}


public function result($examId)
{
    $attempt = ExamAttempt::where('exam_id', $examId)
        ->where('student_id', auth()->id())
        ->firstOrFail();

    $exam = Exam::find($examId);

    return [
        'score' => $attempt->score,
        'pass' => $attempt->score >= $exam->pass_marks,
        'duration' => $exam->duration_minutes
    ];
}


public function show(Exam $exam)
{
    $attempt = ExamAttempt::firstOrCreate(
        ['exam_id' => $exam->id, 'student_id' => Auth::id()],
        ['started_at' => now()]
    );

    $questions = $exam->questions; // important!
    return view('admin.exams.show', compact('exam', 'questions', 'attempt'));
}


public function submit(Request $request, Exam $exam)
{
    $attempt = ExamAttempt::where('exam_id', $exam->id)
        ->where('student_id', Auth::id())
        ->firstOrFail();

    $score = 0;
    $answers = $request->input('answers', []);

    foreach ($answers as $question_id => $selected_option) {
        $question = $exam->questions()->find($question_id);
        if (!$question) continue;

        // Case-insensitive check
        if (strtolower($question->correct_option) === strtolower($selected_option)) {
            $score += $question->marks ?? 1;
        }

        ExamAnswer::updateOrCreate(
            ['exam_attempt_id' => $attempt->id, 'question_id' => $question_id],
            ['selected_option' => $selected_option]
        );
    }

    $attempt->update([
        'score' => $score,
        'status' => 'submitted',
        'submitted_at' => now()
    ]);

    return redirect()->route('student.exams.result', $exam->id);
}

// public function Apishow(Request $request, $examId)
// {
//     if (!auth()->check()) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Unauthenticated'
//         ], 401);
//     }

//     $studentId = auth()->id(); // ✅ NOW NOT NULL

//     $exam = Exam::with('questions')->findOrFail($examId);

//     $attempt = ExamAttempt::firstOrCreate(
//         [
//             'exam_id' => $exam->id,
//             'student_id' => $studentId,
//         ],
//         [
//             'started_at' => now(),
//         ]
//     );

//     return response()->json([
//         'success' => true,
//         'exam' => [
//             'id' => $exam->id,
//             'title' => $exam->title,
//             'duration' => $exam->duration,
//             'total_marks' => $exam->total_marks,
//         ],
//         'attempt' => [
//             'id' => $attempt->id,
//             'started_at' => $attempt->started_at,
//         ],
//         'questions' => $exam->questions->map(function ($q) {
//             return [
//                 'id' => $q->id,
//                 'question' => $q->question,
//                 'marks' => $q->marks,
//                 'options' => [
//                     'A' => $q->option_a,
//                     'B' => $q->option_b,
//                     'C' => $q->option_c,
//                     'D' => $q->option_d,
//                 ],
//             ];
//         }),
//     ]);
// }



// public function Apishow(Request $request, $examId)
// {
//     if (!auth()->check()) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Unauthenticated'
//         ], 401);
//     }

//     $studentId = auth()->id();

//     $now = now();

//     // Get exam
//     $exam = Exam::with('questions')->findOrFail($examId);

//     // 🔒 LIVE EXAM CHECK
//     if (!$exam->start_time || !$exam->end_time) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Exam is not scheduled yet'
//         ], 403);
//     }

//     if ($now->lt($exam->start_time)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Exam has not started yet'
//         ], 403);
//     }

//     if ($now->gt($exam->end_time)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Exam time is over'
//         ], 403);
//     }

//     // ✅ Create or get attempt ONLY if live
//     $attempt = ExamAttempt::firstOrCreate(
//         [
//             'exam_id' => $exam->id,
//             'student_id' => $studentId,
//         ],
//         [
//             'started_at' => now(),
//         ]
//     );

//     return response()->json([
//         'success' => true,
//         'exam' => [
//             'id' => $exam->id,
//             'title' => $exam->title,
//             'duration' => $exam->duration_minutes,
//             'total_marks' => $exam->total_marks,
//             'start_time' => $exam->start_time,
//             'end_time' => $exam->end_time,
//         ],
//         'attempt' => [
//             'id' => $attempt->id,
//             'started_at' => $attempt->started_at,
//         ],
//         'questions' => $exam->questions->map(function ($q) {
//             return [
//                 'id' => $q->id,
//                 'question' => $q->question,
//                 'marks' => $q->marks,
//                 'options' => [
//                     'A' => $q->option_a,
//                     'B' => $q->option_b,
//                     'C' => $q->option_c,
//                     'D' => $q->option_d,
//                 ],
//             ];
//         }),
//     ]);
// }
public function Apishow(Request $request, $examId)
{
    if (!auth()->check()) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated'
        ], 401);
    }

    $studentId = auth()->id();

    // Get exam with questions
    $exam = Exam::with('questions')->findOrFail($examId);

    // ✅ Create or get attempt (NO time restriction)
    $attempt = ExamAttempt::firstOrCreate(
        [
            'exam_id' => $exam->id,
            'student_id' => $studentId,
        ],
        [
            'started_at' => now(),
        ]
    );

    return response()->json([
        'success' => true,
        'exam' => [
            'id' => $exam->id,
            'title' => $exam->title,
            'duration' => $exam->duration_minutes,
            'total_marks' => $exam->total_marks,
            'start_time' => $exam->start_time,
            'end_time' => $exam->end_time,
        ],
        'attempt' => [
            'id' => $attempt->id,
            'started_at' => $attempt->started_at,
        ],
        'questions' => $exam->questions->map(function ($q) {
            return [
                'id' => $q->id,
                'question' => $q->question,
                'marks' => $q->marks,
                'options' => [
                    'A' => $q->option_a,
                    'B' => $q->option_b,
                    'C' => $q->option_c,
                    'D' => $q->option_d,
                ],
            ];
        }),
    ]);
}


// Blade page to show live exams
public function liveExamPage()
{
    $exams = Exam::all();
    return view('admin.exams.live', compact('exams'));
}

// Start / schedule live exam
public function startLiveExam(Request $request)
{
    $request->validate([
        'exam_id' => 'required|exists:exams,id',
        'duration' => 'required|integer|min:1',
    ]);

    $exam = Exam::findOrFail($request->exam_id);
    $exam->start_time = now(); // start now
    $exam->end_time = now()->addMinutes($request->duration); // auto calculate end
    $exam->save();

    return redirect()->back()->with('success', 'Live exam started successfully.');
}

public function stopLiveExam(Request $request)
{
    $request->validate([
        'exam_id' => 'required|exists:exams,id',
    ]);

    $exam = Exam::findOrFail($request->exam_id);

    // Stop exam immediately
    $exam->end_time = now();
    $exam->save();

    return redirect()->back()->with('success', 'Live exam stopped successfully.');
}



}
