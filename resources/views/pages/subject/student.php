<?php

namespace App\Http\Controllers;

use App\Models\UploadedPdf;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class   Student extends Controller
{
    public function index()
    {
        // Only students
        $students = User::where('role', 'student')->get();
        return view('pages.students.index', compact('students'));
    }

    public function create()
    {
        return view('pages.students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:6',
            'role'      => 'required|string|in:student,teacher',
            'img'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = new User();
        $user->user_name = $request->user_name;
        $user->email     = $request->email;
        $user->password  = Hash::make($request->password);
        $user->role      = $request->role;

        if ($request->hasFile('img')) {
            $user->img = $request->file('img')->store('users', 'public');
        }

        $user->save();

        return redirect()->route('student.index')->with('success', 'Student created successfully.');
    }

    public function edit(User $student)
    {
        return view('pages.students.edit', compact('student'));
    }

    public function update(Request $request, User $student)
    {
        $request->validate([
            'user_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . $student->id,
            'role'      => 'required|string|in:student,teacher',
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

        return redirect()->route('student.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(User $student)
    {
        $student->delete();
        return redirect()->route('student.index')->with('success', 'Student deleted successfully.');
    }




}
