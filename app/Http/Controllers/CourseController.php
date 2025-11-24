<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    /**
     * Display the courses page
     * Shows all courses in the databse
     */
    public function index()
    {
        $courses = Course::latest()->get();
        return view('courses', compact('courses'));
    }

    /**
     * Store a new course in database
     * Validates input then creates course
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);
        $validated = $request->validate([
            'course_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        Course::create($validated);
        return redirect()->back()->with('success', 'Course added successfully!');
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'course_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $course->update($validated);
        return redirect()->back()->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->back()->with('success', 'Course deleted successfully!'); 
    }
}
