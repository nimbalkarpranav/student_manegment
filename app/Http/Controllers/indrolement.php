<?php
namespace App\Http\Controllers;

use App\Models\corse;
use App\Models\Indrolements;
use App\Models\sessions;
use App\Models\UploadedPdf;
use App\Models\User;
use Illuminate\Http\Request;

class  Indrolement extends Controller
{
    /**
     * Display a listing of the resource.
     */

public function addToCart(Request $request)
{
    $user = auth()->user();

    // 1. Validate course
    $course = corse::find($request->course_id);
    if (!$course) {
        return response()->json([
            'success' => false,
            'message' => 'Course not found',
        ], 404);
    }

    // 2. Check if already added
    $alreadyExists = Indrolements::where('student_id', $user->id)
        ->where('cores_id', $course->id)
        ->where('status', 'pending')
        ->first();

    if ($alreadyExists) {
        return response()->json([
            'success' => false,
            'message' => 'Course already in cart',
        ], 409); // 409 Conflict
    }

    // 3. Add to cart
    Indrolements::create([
        'student_id' => $user->id,
        'cores_id' => $course->id,
        'sell_price' => $course->sellprice,
        'mrp' => $course->mrp ?? 0,
        'status' => 'pending',
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Added to cart'
    ]);
}

public function cartList()
{
    $user = auth()->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized',
        ], 401);
    }

    $cart = Indrolements::with('course')
        ->where('student_id', $user->id)
        ->where('status', 'pending')
        ->get();

    return response()->json([
        'success' => true,
        'cart' => $cart
    ]);
}
public function removeFromCart($id)
{
    $user = auth()->user();

    $item = Indrolements::where('id', $id)
        ->where('student_id', $user->id)
        ->where('status', 'pending')
        ->first();

    if (!$item) {
        return response()->json([
            'success' => false,
            'message' => 'Item not found',
        ]);
    }

    $item->delete();

    return response()->json([
        'success' => true,
        'message' => 'Removed from cart'
    ]);
}
public function checkout(Request $request)
{
    $user = auth()->user();

    if (!$user) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }

    $items = Indrolements::where('student_id', $user->id)
        ->where('status', 'pending')
        ->get();

    if ($items->isEmpty()) {
        return response()->json(['success' => false, 'message' => 'Cart is empty']);
    }

    foreach ($items as $item) {
        $item->status = 'accepted';
        $item->save();
    }

    return response()->json([
        'success' => true,
        'message' => 'Enrollment completed successfully!',
    ]);
}

public function Apiindex(Request $request)
{
    $user = auth()->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized – no valid token found.',
        ], 401);
    }

    // Fetch only accepted enrollments
    $index = Indrolements::with(['student', 'course'])
        ->where('student_id', $user->id)
        ->where('status', 'accepted')  // 👈 FILTER BY STATUS
        ->get();

    return response()->json([
        'success' => true,
        'data' => $index,
    ]);
}

public function requests()
{
    $requests = Indrolements::with(['student', 'course'])
        ->where('status', 'pending')
        ->get();

    return view('pages.indrolmenet.requests', compact('requests'));
}

public function updateStatus($id, Request $request)
{
    $request->validate([
        'status' => 'required|in:accepted,rejected,pending'
    ]);

    $enroll = Indrolements::findOrFail($id);
    $enroll->status = $request->status;
    $enroll->save();

    return redirect()->back()->with('success', "Status updated to {$request->status}");
}



    public function allCourses()
{
    $courses = corse::all();
    return response()->json(['success' => true, 'data' => $courses]);
}






   public function index()
{
    $index = Indrolements::with(['student', 'course'])->get();

    return view('pages.indrolmenet.index', compact('index'));
}

    // $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $student = User::all();
        $coress = corse::all();
        return view('pages.indrolmenet.create', compact('student', 'coress'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|integer',
            'cores_id' => 'required|integer',
            'sell_price' => 'required|numeric',
            'mrp' => 'required|numeric',
        ]);

        Indrolements::create($request->all());
        return redirect()->route('indrelmenet.index')->with('success', 'Course successfully added!');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Implement edit functionality
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Implement update functionality
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $course = Indrolements::findOrFail($id);
        $course->delete();
        return redirect()->route('indrelmenet.index')->with('success', 'Course deleted successfully');
    }


  public function pdfcreate()
    {

        return view('pages.indrolmenet.pdf', );
    }

public function uploadPdf(Request $request)
{
    $request->validate([
        'course_id' => 'required|integer',
        'subject_id' => 'required|integer',
        'section_id' => 'required|integer',
        'session_id' => 'required|integer',
        'pdf' => 'required|mimes:pdf|max:10240',
    ]);

    $user = auth()->user();
    if (!$user) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }

    // Check if student already uploaded & waiting approval or approved
    $existing = UploadedPdf::where('session_id', $request->session_id)
                ->where('user_id', $user->id)
                ->first();

    if ($existing && $existing->approved == true) {
        return response()->json([
            'success' => false,
            'message' => 'PDF already approved by admin.'
        ], 409);
    }

    if ($existing && $existing->approved == false) {
        return response()->json([
            'success' => false,
            'message' => 'PDF already uploaded. Waiting for admin approval.'
        ], 409);
    }

    $path = $request->file('pdf')->store('uploads/pdfs', 'public');

    // New upload — always approved = false
    $record = UploadedPdf::create([
        'user_id' => $user->id,
        'course_id' => $request->course_id,
        'subject_id'=> $request->subject_id,
        'section_id'=> $request->section_id,
        'session_id'=> $request->session_id,
        'pdf' => $path,
        'approved' => false, // important
    ]);

    return response()->json([
        'success' => true,
        'message' => 'PDF uploaded successfully. Waiting admin approval.',
        'data' => $record,
    ]);
}


public function showapi(){
        $courses = UploadedPdf::all();
    return response()->json(['success' => true, 'data' => $courses]);
}


public function showpdf(){
    $pdf = UploadedPdf::all();
    return view('showpdf',compact('pdf'));

}







}
