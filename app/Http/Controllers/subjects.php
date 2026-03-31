<?php

namespace App\Http\Controllers;

use App\Models\subject;
use Illuminate\Http\Request;

class subjects extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $subjects =subject::all();
       return view('pages.subject.index',compact('subjects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('pages.subject.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request ,subject $subject)
    {
        $request->validate([
        'name'=>'required|string',
        'img'=>'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'Dis'=>'string|required'
        ]);

        $subject->name = $request->name;
        $subject->Dis     = $request->Dis;

        if ($request->hasFile('img')) {
            $subject->img = $request->file('img')->store('sub', 'public');
        }

        $subject->save();

        return redirect()->route('subject.index')->with('success', 'Student created successfully.');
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
    public function edit(subject $subject)
    {
        return view('pages.subject.edit',compact('subject'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, subject $subject)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'Dis' => 'required|string',

            'img'=> 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $subject->name = $request->name;
        $subject->Dis     = $request->Dis;




        if ($request->hasFile('img')) {
            $subject->img = $request->file('img')->store('sub', 'public');
        }

        $subject->save();

        return redirect()->route('subject.index')->with('success', 'Student updated successfully.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(subject $subject)
    { 
       $subject->delete();
    return redirect()->route('subject.index')->with('success', 'Student deleted successfully.');

    }




}
