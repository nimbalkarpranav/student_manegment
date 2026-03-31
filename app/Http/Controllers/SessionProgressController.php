<?php

namespace App\Http\Controllers;

use App\Models\corse;
use App\Models\section;
use App\Models\sessions;
use Illuminate\Http\Request;
use App\Models\SessionProgress;
use App\Models\UploadedPdf;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class SessionProgressController extends Controller
{
    // Create or get progress row
    protected function getOrCreate($userId, $sessionId)
    {
        return SessionProgress::firstOrCreate(
            ['user_id' => $userId, 'session_id' => $sessionId],
            ['total_progress' => 0]
        );
    }

    // Recalculate total % (25 each)
    protected function recalcProgress(SessionProgress $p)
    {
        $count = 0;
        if ($p->video_done)     $count++;
        if ($p->pdf_viewed)     $count++;
        if ($p->task_uploaded)  $count++;
        if ($p->exam_done)      $count++;

        $p->total_progress = $count * 25;
        $p->save();
    }

    // API for marking steps: video, pdf, task, exam
    public function markStep(Request $request)
    {
        $request->validate([
            'session_id' => 'required|integer',
            'step' => 'required|in:video,pdf,task,exam',
        ]);

        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $progress = $this->getOrCreate($user->id, $request->session_id);

        switch ($request->step) {

            case 'video':
                $progress->video_done = true;
                break;

            case 'pdf':
                $progress->pdf_viewed = true;
                break;

            case 'task':
                // only mark task if a file exists
                $uploaded = UploadedPdf::where('user_id', $user->id)
                    ->where('session_id', $request->session_id)
                    ->exists();

                if (!$uploaded) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No task/pdf uploaded for this session.'
                    ], 400);
                }

                $progress->task_uploaded = true;
                break;

            case 'exam':
                $progress->exam_done = true;
                break;
        }

        $progress->save();
        $this->recalcProgress($progress);

        return response()->json(['success' => true, 'progress' => $progress]);
    }

    // Get progress for a session
    public function getProgress($sessionId)
    {
        $user = auth()->user();
        if (!$user) return response()->json(['success' => false], 401);

        $p = SessionProgress::where('user_id', $user->id)
            ->where('session_id', $sessionId)
            ->first();

        return response()->json(['success' => true, 'progress' => $p]);
    }


    // ======== FIXED update() FUNCTION ========
public function update(Request $request)
{
    $request->validate([
        'user_id' => 'required|integer',
        'section_id' => 'required|integer',
        'session_id' => 'required|integer',
        'field' => 'required|string|in:video,pdf,task,exam',
    ]);

    try {

        // map field → database column
        $map = [
            'video' => 'video_done',
            'pdf'   => 'pdf_viewed',
            'task'  => 'task_uploaded',
            'exam'  => 'exam_done'
        ];

        $column = $map[$request->field];

        // get or create progress row for this session
        $progress = SessionProgress::updateOrCreate(
            [
                'user_id' => $request->user_id,
                'section_id' => $request->section_id,
                'session_id' => $request->session_id,
            ],
            [] // no default values
        );

        // update selected field
        $progress->$column = 1;

        // ★ RECALCULATE PERCENTAGE ★
        $completed = 0;
        if ($progress->video_done)    $completed++;
        if ($progress->pdf_viewed)    $completed++;
        if ($progress->task_uploaded) $completed++;
        if ($progress->exam_done)     $completed++;

        // 4 items → 25% each
        $progress->total_progress = $completed * 25;

        $progress->save();

        return response()->json([
            'success' => true,
            'message' => 'Progress updated successfully',
            'progress' => $progress
        ]);

    } catch (\Throwable $e) {

        return response()->json([
            'success' => false,
            'message' => 'Server error',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function fetchSectionsWithProgress(Request $request, $subject_id)
{
    $user_id = $request->user_id;

    $sections = Section::where('sub_id', $subject_id)
        ->withCount(['sessions as total_sessions'])
        ->get();

    foreach ($sections as $section) {

        $completed =  SessionProgress::where('user_id', $user_id)
            ->where('section_id', $section->id)
            ->where('total_progress', 100)
            ->count();

        $section->completed_sessions = $completed;
        $section->progress = $section->total_sessions > 0
            ? round(($completed / $section->total_sessions) * 100)
            : 0;

        // lock logic
        $section->is_locked = $section->progress < 100 && $section->id != $sections->first()->id;
    }

    return response()->json([
        "success" => true,
        "sections" => $sections
    ]);
}




public function getSectionProgress($sectionId, $userId)
{
    // 1️⃣ Get all sessions of this section
    $totalSessions = sessions::where('section_id', $sectionId)->count();

    if ($totalSessions == 0) {
        return response()->json([
            'success' => true,
            'section_id' => $sectionId,
            'total_sessions' => 0,
            'completed_sessions' => 0,
            'progress' => 0
        ]);
    }

    // 2️⃣ Get session progress grouped by session_id
    $completedSessions = \App\Models\SessionProgress::where('section_id', $sectionId)
        ->where('user_id', $userId)
        ->where(function ($q) {
            $q->where('video_done', 1)
              ->orWhere('pdf_viewed', 1)
              ->orWhere('task_uploaded', 1)
              ->orWhere('exam_done', 1);
        })
        ->distinct('session_id')
        ->count('session_id');

    // 3️⃣ Calculate progress %
    $progress = round(($completedSessions / $totalSessions) * 100);

    return response()->json([
        'success' => true,
        'section_id' => $sectionId,
        'total_sessions' => $totalSessions,
        'completed_sessions' => $completedSessions,
        'progress' => $progress
    ]);
}

public function getSubjectProgress($subjectId, $userId)
{
    // Get subject details
    $subject = \App\Models\Subject::find($subjectId);

    if (!$subject) {
        return response()->json([
            'success' => false,
            'message' => 'Subject not found'
        ], 404);
    }

    // 1️⃣ Get all sections under the subject
    $sections = Section::where('sub_id', $subjectId)->get();

    if ($sections->isEmpty()) {
        return response()->json([
            'success' => true,
            'subject_id' => $subjectId,
            'subject_name' => $subject->name,
            'total_sections' => 0,
            'completed_sections' => 0,
            'progress' => 0
        ]);
    }

    $totalSections = $sections->count();
    $sectionProgressSum = 0;
    $completedSectionsCount = 0;

    foreach ($sections as $section) {
        $totalSessions = sessions::where('section_id', $section->id)->count();

        if ($totalSessions == 0) {
            $sectionProgress = 0;
        } else {
            $completedSessions = SessionProgress::where('section_id', $section->id)
                ->where('user_id', $userId)
                ->where(function ($q) {
                    $q->where('video_done', 1)
                      ->orWhere('pdf_viewed', 1)
                      ->orWhere('task_uploaded', 1)
                      ->orWhere('exam_done', 1);
                })
                ->distinct('session_id')
                ->count('session_id');

            $sectionProgress = ($completedSessions / $totalSessions) * 100;

            // Count sections with any progress
            if ($completedSessions > 0) {
                $completedSectionsCount++;
            }
        }

        $sectionProgressSum += $sectionProgress;
    }

    // 2️⃣ Subject progress = average of section progress
    $subjectProgress = round($sectionProgressSum / $totalSections);

    return response()->json([
        'success' => true,
        'subject_id' => $subjectId,
        'subject_name' => $subject->name,
        'total_sections' => $totalSections,
        'completed_sections' => $completedSectionsCount,
        'progress' => $subjectProgress
    ]);
}





public function getCourseProgress($courseId, $userId)
{
    // Get the course with subjects
    $course = corse::find($courseId);

    if (!$course) {
        return response()->json([
            'success' => false,
            'message' => 'Course not found'
        ], 404);
    }

    // Get subject IDs from course (JSON array)
    $subjectIds = json_decode($course->sub_id, true) ?? [];

    if (empty($subjectIds)) {
        return response()->json([
            'success' => true,
            'course_id' => $courseId,
            'course_name' => $course->name,
            'total_subjects' => 0,
            'completed_subjects' => 0,
            'progress' => 0,
            'subjects' => []
        ]);
    }

    $totalSubjects = count($subjectIds);
    $subjectProgressSum = 0;
    $completedSubjectsCount = 0;
    $subjectDetails = [];

    foreach ($subjectIds as $subjectId) {
        // Calculate progress for each subject
        $sections = Section::where('sub_id', $subjectId)->get();
        $subject = \App\Models\Subject::find($subjectId);

        if ($sections->isEmpty()) {
            $subjectProgress = 0;
        } else {
            $sectionProgressSum = 0;
            $totalSections = $sections->count();

            foreach ($sections as $section) {
                $totalSessions = sessions::where('section_id', $section->id)->count();

                if ($totalSessions > 0) {
                    $completedSessions = SessionProgress::where('section_id', $section->id)
                        ->where('user_id', $userId)
                        ->where(function ($q) {
                            $q->where('video_done', 1)
                              ->orWhere('pdf_viewed', 1)
                              ->orWhere('task_uploaded', 1)
                              ->orWhere('exam_done', 1);
                        })
                        ->distinct('session_id')
                        ->count('session_id');

                    $sectionProgress = ($completedSessions / $totalSessions) * 100;
                    $sectionProgressSum += $sectionProgress;
                }
            }

            $subjectProgress = round($sectionProgressSum / $totalSections);
        }

        // Count as completed if progress is 100%
        if ($subjectProgress == 100) {
            $completedSubjectsCount++;
        }

        $subjectProgressSum += $subjectProgress;

        // Collect subject details
        $subjectDetails[] = [
            'subject_id' => $subjectId,
            'subject_name' => $subject->name ?? 'Unknown',
            'progress' => $subjectProgress
        ];
    }

    // Calculate overall course progress (average of all subjects)
    $courseProgress = round($subjectProgressSum / $totalSubjects);

    return response()->json([
        'success' => true,
        'course_id' => $courseId,
        'course_name' => $course->name,
        'total_subjects' => $totalSubjects,
        'completed_subjects' => $completedSubjectsCount,
        'progress' => $courseProgress,
        'subjects' => $subjectDetails
    ]);
}

}
