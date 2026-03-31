<?php

namespace App\Http\Controllers;

use App\Models\section;
use App\Models\subject;
use App\Models\User;
use DB;
use Illuminate\Http\Request;

class Sections extends Controller
{
    /**
     * Display a listing of the resource.
     *


     */
//     public function index1(Request $request)
// {
//     $search = $request->input('search');

//     $students = User::query()
//         ->where('role', 'student')
//         ->when($search, function ($query, $search) {
//             $query->where(function ($q) use ($search) {
//                 $q->where('user_name', 'like', "%{$search}%")
//                   ->orWhere('email', 'like', "%{$search}%");
//             });
//         })
//         ->get();

//     return view('pages.students.index', compact('students', 'search'));
// }

// public function index(Request $request , $subject_id){
//     $subject = subject::with('sections')->findOrFail($subject_id);
//     $search =$request->input('search');
//     $section = section::query()
//      ->when($search,function($query,$search){
//          $query->where(function ($q) use ($search) {
//      $q->where('tital', 'like', "%{$search}%")
//        ->orWhere('dis', 'like', "%{$search}%");

//     });
// })->get();

// return view('pages.section.index', compact('subject'));
// }







public function index($subject_id)
{
     $subject = subject::with('sections')->findOrFail($subject_id);

    return view('pages.section.index', compact('subject'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create($subject_id)
    {
        $sub = subject::all();
        $selectedSubjectId = $subject_id;
        return view('pages.section.create', compact('sub', 'selectedSubjectId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'tital'=>'required|string',
            'dis'=>'required|string',
            'sub_id'=>'string|required'
        ]);

    section::create($request->all());
        return redirect()->route('section.index', $request->sub_id)
                         ->with('success', 'Section created successfully.');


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
    public function edit(section $section)
    {
        $sub=subject::all();
        return view('pages.section.edit',compact('section','sub'));
     }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Section $section)
{
    $request->validate([
        'tital'  => 'required|string',
        'dis'    => 'required|string',
        'sub_id' => 'required|integer',
        'img'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // Update text fields
    $section->tital  = $request->tital;
    $section->dis    = $request->dis;
    $section->sub_id = $request->sub_id;

    // Handle image upload
    if ($request->hasFile('img')) {

        // Delete old image
        if ($section->img && file_exists(public_path('section/'.$section->img))) {
            unlink(public_path('section/'.$section->img));
        }

        $image = $request->file('img');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('section'), $imageName);

        $section->img = $imageName;
    }

    $section->save();

    return redirect()
        ->route('section.index')
        ->with('success', 'Section updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(section $section)
    {
        $section->delete();
        return redirect()->route('section.index')->with('success', 'section delete successfully.');

    }















        public function getSectionsBySubject($subject_id)
{
    $subject = Subject::with('sections')->find($subject_id);

    if (!$subject) {
        return response()->json([
            'success' => false,
            'message' => 'Subject not found',
        ], 404);
    }

    return response()->json([
        'success' => true,
        'sections' => $subject->sections,
    ]);
}   









////////////////////////////////////marks////////////////////////////
public function markCompleted(Request $request)
{
    $request->validate([
        'user_id' => 'required',
        'session_id' => 'required',
    ]);

    $exists = DB::table('completed_sessions')
                ->where('user_id', $request->user_id)
                ->where('session_id', $request->session_id)
                ->first();

    if(!$exists){
        DB::table('completed_sessions')->insert([
            'user_id' => $request->user_id,
            'session_id' => $request->session_id,
        ]);
    }

    return response()->json(['success' => true]);
}

}
