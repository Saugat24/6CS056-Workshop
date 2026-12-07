<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display student page
    public function index()
    {
        return view('student.list');
    }

    // Return student data using JSON for Fetch API
    public function data(Request $request)
    {
        // Get search keyword
        $search = $request->query('search', '');

        // Get current page
        $page = max(1, $request->integer('page', 1));

        // Students per page
        $perPage = 10;

        // Create query
        $query = Student::query();

        // Search students by name
        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Get total number of students
        $totalStudents = (clone $query)->count();

        // Calculate last page
        $lastPage = max(
            1,
            (int) ceil($totalStudents / $perPage)
        );

        // Prevent invalid page number
        $page = min($page, $lastPage);

        // Retrieve students for current page
        $students = $query
            ->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Return JSON response
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage
        ]);
    }

    // Show create form
    public function create()
    {
        return view('student.create');
    }

    // Store new student
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully!');
    }

    // Show student details
    public function show(Student $student)
    {
        return view('student.detail', compact('student'));
    }

    // Show edit form
    public function edit(Student $student)
    {
        return view('student.edit', compact('student'));
    }

    // Update student
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate($this->rules($student));

        $student->update($validated);

        return redirect()->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    // Validation rules
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],

            'phone' => 'required|string|max:20',

            'address' => 'nullable|string|max:500',

            'date_of_birth' => 'nullable|date',
        ];
    }
}
