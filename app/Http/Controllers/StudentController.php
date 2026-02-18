<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{

    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function show($id)
    {
        $student = Student::with('courses')->findOrFail($id);
        return view('students.show', compact('student'));
    }
    public function store(Request $request)
    {
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'student_number' => 'required|string|unique:students,student_number',
        'email' => 'required|email|unique:students,email',
    ]);

    Student::create($request->only('first_name', 'last_name', 'student_number', 'email'));

    return redirect('/enrollment')->with('success', 'Student created successfully!');
    }

}
