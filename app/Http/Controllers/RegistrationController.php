<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index()
    {
        $registrations = Registration::with(['student', 'course'])->get();
        return view('registrations.index', compact('registrations'));
    }

    public function create()
    {
        $students = Student::all();
        $courses = Course::all();
        return view('registrations.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
        ]);

        $exists = Registration::where('student_id', $validated['student_id'])
                              ->where('course_id', $validated['course_id'])
                              ->exists();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'Student is already registered for this course.')
                ->withInput();
        }

        Registration::create($validated);
        return redirect()->route('registrations.index')
            ->with('success', 'Student registered for course successfully.');
    }

    public function destroy(Registration $registration)
    {
        $registration->delete();
        return redirect()->route('registrations.index')
            ->with('success', 'Registration cancelled successfully.');
    }
}