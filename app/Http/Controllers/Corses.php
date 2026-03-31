<?php

namespace App\Http\Controllers;

use App\Models\corse;
 use App\Models\Subject;
use Illuminate\Http\Request;

class  Corses extends Controller
{

    public function index()
    {
        $courses =  corse::all();
        return view('pages.corse.index', compact('courses'));
    }


    public function create()
    {
        $subjects = Subject::all();
        return view('pages.corse.create', compact('subjects'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'dis' => 'required|string',
            'sellprice' => 'required|string',
            'mrp' => 'required|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'sub_id' => 'required|array',
        ]);

        $course = new corse();
        $course->name = $request->name;
        $course->dis = $request->dis;
        $course->sellprice = $request->sellprice;
        $course->mrp = $request->mrp;
        $course->sub_id = json_encode($request->sub_id);

         if ($request->hasFile('img')) {
            $course->img = $request->file('img')->store('courses', 'public');
        }

        $course->save();

        return redirect()->route('corse.index')->with('success', 'Course created successfully.');
    }






    public function edit($id)
    {
        $course = corse::findOrFail($id);
        $subjects = Subject::all();
        // return view('pages.corse.edit', compact('course', 'subjects'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'dis' => 'required|string',
            'sellprice' => 'required|string',
            'mrp' => 'required|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'sub_id' => 'required|array',
        ]);

        $course =  corse::findOrFail($id);
        $course->name = $request->name;
        $course->dis = $request->dis;
        $course->sellprice = $request->sellprice;
        $course->mrp = $request->mrp;


        $course->sub_id = json_encode($request->sub_id);

         if ($request->hasFile('img')) {
            $course->img = $request->file('img')->store('courses', 'public');
        }

        $course->save();

        return redirect()->route('corse.index')->with('success', 'Course updated successfully.');
    }


    public function destroy($id)
    {
        $course = corse::findOrFail($id);
        $course->delete();
        return redirect()->route('corse.index')->with('success', 'Course deleted successfully.');
    }





        public function getSubjects($id)
{
    $course = corse::findOrFail($id);


    $subjectIds = json_decode($course->sub_id, true);


    $subjects = Subject::whereIn('id', $subjectIds)->get();

    return response()->json([
        'success' => true,
        'course' => $course->name,
        'subjects' => $subjects,
    ]);


}
public function apiCourses()
{
    $courses = corse::select('id', 'name', 'dis as description', 'img', 'price', 'mrp', 'sub_id')->get();

    return response()->json([
        'success' => true,
        'courses' => $courses,
    ]);
}

}
