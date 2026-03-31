<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\UserActivity;

class UserActivityController extends Controller
{
    public function saveTime(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'minutes' => 'required|integer|min:1',
        ]);

        UserActivity::create([
            'user_id' => $request->user_id,
            'time_spent' => $request->minutes * 60, // convert to seconds
            'login_time' => now(),
            'logout_time' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Time saved',
        ]);
    }

        public function index()
    {
        // Load all students with their total time spent
        $students = User::where('role', 'student')
            ->withSum('activity as total_seconds', 'time_spent')
            ->get();

        return view('pages.students.time_report', compact('students',));
    }

//     public function start(Request $request)
// {
//     $user = $request->user();

//     $activity = UserActivity::firstOrCreate(['user_id' => $user->id]);

//     // Start time
//     $activity->last_login_at = now();
//     $activity->save();

//     return response()->json(['success' => true]);
// }
// public function stop(Request $request)
// {
//     $user = $request->user();

//     $activity = UserActivity::where('user_id', $user->id)->first();

//     if ($activity && $activity->last_login_at) {

//         $start =  Carbon::parse($activity->last_login_at);
//         $end = now();

//         $seconds = $end->diffInSeconds($start);

//         $activity->time_spent += $seconds;
//         $activity->last_logout_at = $end;
//         $activity->save();
//     }

//     return response()->json(['success' => true]);
// }

}
