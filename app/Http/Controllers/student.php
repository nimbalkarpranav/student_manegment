<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class   Student extends Controller
{
public function index(Request $request)
{
    $search = $request->input('search');

    $students = User::query()
        ->where('role', 'student')
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('user_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        })
        ->get();

    return view('pages.students.index', compact('students', 'search'));
}
// public function index(Request $request)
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
//         ->orderBy('id', 'desc')
//         ->paginate(10)
//         ->appends(['search' => $search]);

//     return view('pages.students.index', compact('students', 'search'));
// }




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
            'role'      => 'required|string',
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
            'role'      => 'required|string',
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
