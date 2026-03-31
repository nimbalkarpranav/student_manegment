<?php
namespace App\Http\Controllers;

use App\Models\EnrollmentRequest;
use App\Models\Indrolements;
use Illuminate\Http\Request;
use Auth;

class EnrollmentRequestController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:corse,id',
        ]);

        $studentId = Auth::id();

        $existing = Indrolements::where('student_id', $studentId)
            ->where('course_id', $request->course_id)
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            return response()->json(['success' => false, 'message' => 'Request already pending']);
        }

        Indrolements::create([
            'student_id' => $studentId,
            'course_id' => $request->course_id,
        ]);

        return response()->json(['success' => true, 'message' => 'Request sent to admin']);
    }

    public function index()
    {
        // For admin to view all pending requests
        $requests = Indrolements::with(['student', 'course'])->latest()->get();
        return response()->json(['success' => true, 'data' => $requests]);
    }

    public function updateStatus(Request $request, $id)
    {
        $enroll = Indrolements::findOrFail($id);
        $enroll->status = $request->status; // approved or rejected
        $enroll->save();

        // If approved → Add to indrolement table
        if ($request->status === 'approved') {
             Indrolements::create([
                'student_id' => $enroll->student_id,
                'cores_id' => $enroll->course_id,
                'status' => 'active',
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Status updated']);
    }
}
