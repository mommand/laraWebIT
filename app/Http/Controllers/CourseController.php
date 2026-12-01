<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // Display the normal dashboard.
    public function index(Request $request)
    {
        return $this->renderDashboard($request);
    }

    // Validate and register a new course.
    public function store(Request $request)
    {
        $validated = $this->validateCourse($request);

        // Get ownership from the signed-in session.
        $validated['user_id'] = $request->user()->id;

        Course::create($validated);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Course registered successfully!');
    }

    // Display the selected course's details.
    public function show(Request $request, int $course)
    {
        $viewing = $this->findOwnedCourse($request, $course);

        return $this->renderDashboard(
            $request,
            null,
            $viewing
        );
    }

    // Load the selected course into the edit form.
    public function edit(Request $request, int $course)
    {
        $editing = $this->findOwnedCourse($request, $course);

        return $this->renderDashboard(
            $request,
            $editing
        );
    }

    // Save changes to the selected course.
    public function update(Request $request, int $course)
    {
        $record = $this->findOwnedCourse($request, $course);

        $validated = $this->validateCourse(
            $request,
            $record
        );

        $record->update($validated);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Course updated successfully!');
    }

    // Delete the selected course.
    public function destroy(Request $request, int $course)
    {
        $record = $this->findOwnedCourse($request, $course);

        $record->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Course deleted successfully!');
    }

    // Retrieve the course list and supply all dashboard variables.
    private function renderDashboard(
        Request $request,
        ?Course $editing = null,
        ?Course $viewing = null
    ) {
        $courses = Course::where(
            'user_id',
            $request->user()->id
        )
            ->latest()
            ->orderByDesc('id')
            ->paginate(8);
            

        return view('dashboard', [
            'courses' => $courses,
            'editing' => $editing,
            'viewing' => $viewing,
        ]);
    }

    // Find a course that belongs to the signed-in user.
    private function findOwnedCourse(
        Request $request,
        int $course
    ): Course {
        return Course::where(
            'user_id',
            $request->user()->id
        )->findOrFail($course);
    }

    // Share the same validation rules between registration and editing.
    private function validateCourse(
        Request $request,
        ?Course $course = null
    ): array {
        $uniqueCode = Rule::unique('courses', 'course_code')
            ->where('user_id', $request->user()->id);

        // During editing, exclude this record from the duplicate check.
        if ($course !== null) {
            $uniqueCode->ignore($course);
        }

        return $request->validate([
            'course_code' => [
                'required',
                'string',
                'max:20',
                $uniqueCode,
            ],

            'course_name' => [
                'required',
                'string',
                'max:150',
            ],

            'credit_hours' => [
                'required',
                'integer',
                'between:3,9',
            ],

            'semester' => [
                'required',
                'string',
                Rule::in([
                    'Spring 2026',
                    'Fall 2026',
                ]),
            ],
        ]);
    }
}