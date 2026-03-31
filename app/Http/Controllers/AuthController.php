<?php

namespace App\Http\Controllers;

use App\Mail\SendOtpMail;
use App\Models\Device;
use App\Models\LoginActivity;
use App\Models\section;
use App\Models\subject;
use App\Models\teacher;
use App\Models\UploadedPdf;
use App\Models\User;
use App\Models\UserActivity;
use Auth;
use Illuminate\Support\Facades\Http;

use Hash;
use Illuminate\Http\Request;
 use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Mailable;
use Exception;
class AuthController extends Controller
{
public function register(Request $request)
{


    $user = new User();
    $user->user_name = $request->user_name;
    $user->email     = $request->email;
    $user->password  = bcrypt($request->password);
    $user->role      = $request->role;

    if ($request->hasFile('img')) {
        $user->img = $request->file('img')->store('users', 'public');
    }

    $user->save();

    return redirect()->route('auth.login')->with('success', 'Registered successfully! Please login.');
}

 public function edit(User $student)
{
    return view('auth.edit', compact('student'));
}

 public function update(Request $request, User $student)
{
    $request->validate([
        'user_name' => 'required|string|max:255',
        'email'     => 'required|email|unique:users,email,' . $student->id,
        'role'      => 'required|string|in:student,teacher,admin',
        'img'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $student->user_name = $request->user_name;
    $student->email     = $request->email;
    $student->role      = $request->role;

    if ($request->filled('password')) {
        $student->password = Hash::make($request->password);
    }

    if ($request->hasFile('img')) {
        $student->img = $request->file('img')->store('users', 'public');
    }

    $student->save();

    return redirect()->route('profile.name')->with('success', 'Student updated successfully.');
}



   public function updateuser(Request $request,User $user){
     $request->validate([
    "user_name"=>"required|string",
    'email'=>'required|string',
    'password'=>'required|string',
    'role'=>'required|string|in:admin,student,teacher'

     ]);
     $user->update($request->all());

   return redirect()->route('auth.login')->with('success','successfully');

   }


public function login(Request $request)
{
    // Validate only email & password
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6',
    ]);

    $email = $request->email;
    $password = $request->password;

    // 1️⃣ Check users table (admin & student)
    $user = User::where('email', $email)->first();

    if($user && Hash::check($password, $user->password)) {

        session([
            'login_id' => $user->id,
            'type' => $user->role  // 'admin' or 'student'
        ]);

        if($user->role === 'admin'){
            return redirect()->intended('/');
        } elseif($user->role === 'student') {
            if($user->is_active == 1){
                return redirect()->route('student.dashboard');
            } else {
                return back()->with('error', 'Admin has not activated your account yet.');
            }
        }
    }

    // 2️⃣ Check teacher table
    $teacher = teacher::where('email', $email)->first();

    if($teacher && Hash::check($password, $teacher->password)) {

        session([
            'login_id' => $teacher->id,
            'type' => 'teacher'
        ]);

        return redirect()->route('teacher.dashboard');
    }

    // 3️⃣ If not found in either table
    return back()->withErrors(['email' => 'Invalid credentials.']);
}

// public function applogin(Request $request)
// {
//     $request->validate([
//         'email'    => 'required|email',
//         'password' => 'required|min:6',
//     ]);

//     if (!Auth::attempt($request->only('email', 'password'))) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Invalid email or password.',
//         ], 401);
//     }

//     $user = Auth::user();

//      if ($user->role === 'student' && $user->is_active != 1) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Admin has not accepted your request yet.',
//         ], 403);
//     }

//     // ✅ CREATE SANCTUM TOKEN
//     $token = $user->createToken('auth_token')->plainTextToken;

//      LoginActivity::create([
//         'user_id'   => $user->id,
//         'ip_address'=> $request->ip(),
//         'device'    => $request->header('User-Agent'),
//         'platform'  => 'Mobile App',
//     ]);


//      return response()->json([
//         'success' => true,
//         'message' => 'Login successful',
//         'user'    => [
//             'id'    => $user->id,
//             'name'  => $user->name ?? '',
//             'email' => $user->email,
//             'role'  => $user->role,
//         ],
//         'token' => $token,
//     ]);
// }


// public function applogin(Request $request)
// {
//     $request->validate([
//         'email'    => 'required|email',
//         'password' => 'required|min:6',
//     ]);

//     // ❌ Invalid login
//     if (!Auth::attempt($request->only('email', 'password'))) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Invalid email or password.',
//         ], 401);
//     }

//     $user = Auth::user();

//     // ✅ STUDENT APPROVAL CHECK
//     if ($user->role === 'student' && $user->is_active != 1) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Admin has not accepted your request yet.',
//         ], 403);
//     }

//     // ✅ CREATE SANCTUM TOKEN (ONLY ONCE)
//     $tokenResult = $user->createToken('auth_token');
//     $plainToken  = $tokenResult->plainTextToken;
//     $tokenId     = $tokenResult->accessToken->id;

//     // ✅ SAVE LOGIN ACTIVITY
//     LoginActivity::create([
//         'user_id'    => $user->id,
//         'ip_address' => $request->ip(),
//         'device'     => $request->header('User-Agent'),
//         'platform'   => 'Mobile App',
//     ]);

//      Device::create([
//         'user_id'     => $user->id,
//         'device_name'=> $request->header('User-Agent'),
//         'ip_address' => $request->ip(),
//         'platform'   => 'Mobile App',
//         'token_id'   => $tokenId,
//     ]);

//      return response()->json([
//         'success' => true,
//         'message' => 'Login successful',
//         'user'    => [
//             'id'    => $user->id,
//             'name'  => $user->name ?? '',
//             'email' => $user->email,
//             'role'  => $user->role,
//         ],
//         'token' => $plainToken, // ✅ THIS IS IMPORTANT
//     ]);
// }


public function show($id)
{
    $student = User::with([
        'enrollments.course',
        'uploadedPdfs',
        'orders.items.course',
        'cart.course',
        'activity'
    ])->find($id);

    if (!$student) {
        return redirect()->route('student.index')
            ->with('error', 'Student not found');
    }

    // Load sections with sessions
    $sections = Section::with('sessions')->get();

    // ============================
    // SECTION PROGRESS (API)
    // ============================
    $progressData = [];

    foreach ($sections as $section) {
        $response = Http::get(
            "http://10.157.235.211:8000/api/section/{$section->id}/progress/{$student->id}"
        );

        if ($response->successful()) {
            $progressData[$section->id] = $response->json();
        } else {
            $progressData[$section->id] = [
                'completed_sessions' => 0,
                'total_sessions' => $section->sessions->count(),
                'percentage' => 0
            ];
        }
    }

    // ============================
    // SUBJECT PROGRESS (API)
    // ============================
    $subjectProgress = [];
    $processedSubjects = [];
    $allSubjects = Subject::pluck('name', 'id')->toArray();

    // ============================
    // COURSE PROGRESS - Fetch real progress for each enrolled course
    // ============================
    $courseProgressData = [];

    foreach ($student->enrollments as $en) {
        $course = $en->course;
        $courseId = $course->id;

        try {
            // Fetch real course progress from API
            $response = Http::timeout(5)->get("http://10.157.235.211:8000/api/course/{$courseId}/progress/{$student->id}");

            if ($response->successful()) {
                $data = $response->json();
                $courseProgressData[$courseId] = [
                    'progress' => $data['progress'] ?? 0,
                    'total_subjects' => $data['total_subjects'] ?? 0,
                    'completed_subjects' => $data['completed_subjects'] ?? 0,
                    'subjects' => $data['subjects'] ?? []
                ];
            } else {
                // Fallback if API fails
                $courseProgressData[$courseId] = [
                    'progress' => 0,
                    'total_subjects' => 0,
                    'completed_subjects' => 0,
                    'subjects' => []
                ];
            }
        } catch (Exception $e) {
            $courseProgressData[$courseId] = [
                'progress' => 0,
                'total_subjects' => 0,
                'completed_subjects' => 0,
                'subjects' => []
            ];
        }

        // Get individual subject progress for this course
        $subIds = json_decode($course->sub_id, true) ?? [];

        foreach ($subIds as $subjectId) {
            if (in_array($subjectId, $processedSubjects)) {
                continue;
            }

            $res = Http::get("http://10.157.235.211:8000/api/subject/{$subjectId}/progress/{$student->id}");

            if ($res->successful()) {
                $data = $res->json();
                $subjectProgress[$subjectId] = [
                    'progress' => (int)$data['progress'],
                    'total_sections' => (int)($data['total_sections'] ?? 0),
                    'name' => $data['subject_name'] ?? ($allSubjects[$subjectId] ?? 'Unknown')
                ];
            }

            $processedSubjects[] = $subjectId;
        }
    }

    // ============================
    // TOTAL STUDY TIME
    // ============================
    $totalSeconds = $student->activity->total_seconds ?? 0;
    $hours = floor($totalSeconds / 3600);
    $minutes = floor(($totalSeconds % 3600) / 60);
    $secs = $totalSeconds % 60;

    return view('pages.students.view', compact(
        'student',
        'sections',
        'progressData',
        'subjectProgress',
        'courseProgressData', // Changed from $courseProgress
        'hours',
        'minutes',
        'secs'
    ));
}



public function applogin(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required|min:6',
    ]);

    // ❌ Invalid login
    if (!Auth::attempt($request->only('email', 'password'))) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid email or password.',
        ], 401);
    }

    $user = Auth::user();

    // ❌ Student not active
    if ($user->role === 'student' && $user->is_active != 1) {
        return response()->json([
            'success' => false,
            'message' => 'Admin has not accepted your request yet.',
        ], 403);
    }

    /* ---------------------------------------------------------
       🎯 ADD: Update Login Time in UserActivity (NO BREAK CHANGE)
    ---------------------------------------------------------- */
    UserActivity::updateOrCreate(
        ['user_id' => $user->id],
        [
            'last_login_at' => now()   // store login timestamp
        ]
    );
    /* --------------------------------------------------------- */


    // ✅ TWO-FACTOR CHECK
    if ($user->two_factor_enabled == 1) {

        // Generate OTP
        $otp = rand(100000, 999999);

        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(5);
        $user->save();

        // 🔥 Send event to Pusher
        event(new \App\Events\OtpEvent($otp, $user->id));

        return response()->json([
            'success'    => true,
            'two_factor' => true,
            'user_id'    => $user->id,
            'message'    => 'OTP sent via Pusher',
        ], 200);
    }

    // ✅ Normal login (No OTP)
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'success' => true,
        'two_factor' => false,
        'message' => 'Login successful',
        'user' => [
            'id'    => $user->id,
            'user_name' => $user->user_name,
            'email' => $user->email,
            'role'  => $user->role,
        ],
        'token' => $token,

    ], 200);
}


public function saveTimeSpent(Request $request)
{
    $request->validate([
        'minutes' => 'required|integer|min:1'
    ]);

    $user = $request->user();

    $activity = UserActivity::firstOrCreate([
        'user_id' => $user->id,
    ]);

    $activity->time_spent += $request->minutes;
    $activity->save();

    return response()->json([
        'success' => true,
        'message' => 'Time updated successfully'
    ]);
}

public function applogout(Request $request)
{
    $user = $request->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not authenticated'
        ], 401);
    }

    $activity = UserActivity::where('user_id', $user->id)->first();

    if ($activity && $activity->last_login_at) {

        $minutes = now()->diffInMinutes($activity->last_login_at);

        $activity->time_spent += $minutes;
        $activity->last_logout_at = now();
        $activity->save();
    }

    $user->currentAccessToken()->delete();


    return response()->json([
        'success' => true,
        'message' => 'Logout successful'
    ]);
}


public function saveActiveTime(Request $request)
{
    $request->validate([
        'user_id' => 'required|integer',
        'seconds' => 'required|integer',
    ]);

    UserActivity::create([
        'user_id' => $request->user_id,
        'time_spent' => $request->seconds,
        'login_time' => now(),
        'logout_time' => now(),
    ]);

    return response()->json(['success' => true]);
}





public function appregister(Request $request)
{
    $request->validate([
        'user_name' => 'required|string|max:255',
        'email'     => 'required|email|unique:users,email',
        'password'  => 'required|min:6',
        'role'      => 'required|in:student,teacher,admin',
        'img'       => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $otp = rand(100000, 999999);

    $user = new User();
    $user->user_name = $request->user_name;
    $user->email = $request->email;
    $user->password = bcrypt($request->password);
    $user->role = $request->role;
    $user->is_active = 0;
    $user->otp = $otp;
    $user->otp_expires_at = now()->addMinutes(10);

    if ($request->hasFile('img')) {
        $path = $request->file('img')->store('users', 'public');
        $user->img = $path;
    }

    $user->save();

    try {
            Mail::to($user->email)->send(new SendOtpMail($otp));

    } catch (Exception $e) {
         return response()->json([
            'success' => false,
            'message' => 'Email sending failed',
            'error'   => $e->getMessage(),
        ], 500);
    }

    return response()->json([
        'success' => true,
        'message' => 'Registered successfully! OTP sent.',
    ], 200);
}



public function toggleStatus($id)
{
    $student = User::findOrFail($id);
    $student->is_active = !$student->is_active;
    $student->save();

    return redirect()->back()->with('success', 'Student status updated successfully.');
}





public function profile(Request $request)
{
    $user = $request->user();

    return response()->json([
        'success' => true,
        'user' => [
            'id' => $user->id,
            'user_name' => $user->user_name,
            'email' => $user->email,
            'role' => $user->role,
            'img' => $user->img ? asset('storage/'.$user->img) : null,
        ],
    ], 200);
}



//////////////////////////////////////////////////////''///////////////////////////////////////////////////////////////////////////


public function verifyEmail(Request $request)
{
    $request->validate([
        'email' => 'required|email'
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Email not found'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'message' => 'Email verified'
    ]);
}


public function verifyOldPassword(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'old_password' => 'required'
    ]);

    $user = User::where('email', $request->email)->first();

    if (!Hash::check($request->old_password, $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Old password is incorrect'
        ], 401);
    }

    return response()->json([
        'success' => true,
        'message' => 'Old password verified'
    ]);
}


public function updatePassword(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'new_password' => 'required|min:6'
    ]);

    $user = User::where('email', $request->email)->first();
    $user->password = Hash::make($request->new_password);
    $user->save();

    return response()->json([
        'success' => true,
        'message' => 'Password updated successfully'
    ]);
}



/////////////////////////////////////////////////Login Acttivity //////////////////////////////////////////////


public function loginActivity(Request $request)
{
    $activities = LoginActivity::where('user_id',    operator: $request->user()->id)
        ->latest()
        ->get();

    return response()->json([
        'success' => true,
        'data' => $activities
    ]);
}





/////////////////////////////////////////two step verification ///////////////////////////
// SecurityController.php
public function toggleTwoFactor(Request $request)
{
    $request->validate([
        'user_id' => 'required',
        'status'  => 'required|boolean',
    ]);

    $user = User::find($request->user_id);
    $user->two_factor_enabled = $request->status;
    $user->save();

    return response()->json([
        'success' => true,
        'message' => $request->status
            ? 'Two-step verification enabled'
            : 'Two-step verification disabled',
    ]);
}

public function getTwoFactorStatus($userId)
{
    $user = User::find($userId);

    return response()->json([
        'success' => true,
        'two_factor' => (bool)$user->two_factor_enabled,
    ]);
}



public function verifyOtp(Request $request)
{
    $request->validate([
        'user_id' => 'required',
        'otp' => 'required'
    ]);

    $user = User::find($request->user_id);

    if (!$user || $user->otp != $request->otp) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid OTP'
        ]);
    }

    if (now()->greaterThan($user->otp_expires_at)) {
        return response()->json([
            'success' => false,
            'message' => 'OTP Expired'
        ]);
    }

    // ✅ CLEAR OTP
    $user->otp = null;
    $user->otp_expires_at = null;
    $user->save();

    // ✅ CREATE TOKEN
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'OTP Verified',
        'token' => $token,
        'user' => $user
    ]);
}


     public function approvePdf($id)
{
    $pdf = UploadedPdf::find($id);

    if (!$pdf) {
        return back()->with('error', 'PDF not found');
    }

    $pdf->approved = true;
    $pdf->save();

    return back()->with('success', 'PDF Approved Successfully');
}

public function rejectPdf($id)
{
    $pdf = UploadedPdf::find($id);

    if (!$pdf) {
        return back()->with('error', 'PDF not found');
    }

    // reject = approved stays false
    $pdf->approved = false;
    $pdf->save();

    return back()->with('success', 'PDF Rejected');
}


}
