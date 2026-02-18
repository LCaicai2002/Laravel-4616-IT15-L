<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;

class EnrollmentController extends Controller
{
    public function create()
    {
        $students = Student::all();
        $courses = Course::all();
        return view('enrollment.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
    $request->validate([
        'student_id' => 'nullable|exists:students,id',
        'first_name' => 'required_without:student_id|string|max:255',
        'last_name' => 'required_without:student_id|string|max:255',
        'student_number' => 'required_without:student_id|string|unique:students,student_number',
        'email' => 'required_without:student_id|email|unique:students,email',
        'course_id' => 'required|exists:courses,id',
    ]);

    if ($request->student_id) {
        $student = Student::findOrFail($request->student_id);
    } else {
        $student = Student::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'student_number' => $request->student_number,
            'email' => $request->email,
        ]);
    }

    $course = Course::findOrFail($request->course_id);

    if ($student->courses()->where('course_id', $course->id)->exists()) {
        return redirect()->back()->with('error', 'Student is already enrolled in this course.');
    }

    if ($course->students()->count() >= $course->capacity) {
        return redirect()->back()->with('error', 'Course is already full.');
    }

    $student->courses()->attach($course->id);

    return redirect()->back()->with('success', 'Student enrolled successfully.');
}
    
}
