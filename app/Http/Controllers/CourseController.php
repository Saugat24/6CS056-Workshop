<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Display courses belonging to the logged-in user
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {
            $courses = Course::latest()->get();
        } else {
            $courses = $request->user()->courses()->latest()->get();
        }

        return view('course.list', compact('courses'));
    }

    // Show course creation form
    public function create()
    {
        return view('course.create');
    }

    // Store a new course
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'duration' => 'required|string|max:100',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'required|boolean',
        ]);

        // Automatically assign the logged-in user as owner
        $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    // Show one course
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    // Show edit form
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'duration' => 'required|string|max:100',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'required|boolean',
        ]);

        $course->update($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully!');
    }

    // Delete course
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    public function search(Request $request)
    {
        $search = $request->query('search', '');

        $user = $request->user();

    // Admin can search all courses
        if ($user->role === 'admin') {
            $query = Course::query();
        } else {
        // Normal users can search only their own courses
            $query = $user->courses();
        }

    // Search by course name
        $courses = $query
            ->where('name', 'like', '%' . $search . '%')
            ->latest()
            ->get();

    // Return JSON
        return response()->json($courses);
    }
}



