@php
    $editing = $editing ?? null;
    $viewing = $viewing ?? null;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>Course Dashboard</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

    <!-- Navigation bar -->
    <nav class="navbar navbar-dark bg-primary shadow-sm py-3">
        <div class="container-xxl">

            <a class="navbar-brand fw-semibold"
               href="{{ route('dashboard') }}">
                Course Dashboard
            </a>

            <form method="POST"
                  action="{{ route('logout') }}"
                  class="m-0">

                @csrf

                <button type="submit" class="btn btn-outline-light">
                    Logout
                </button>
            </form>

        </div>
    </nav>

    <main class="container-xxl py-4">

        <!-- Welcome message -->
        <div class="mb-4">
            <h1 class="h3 fw-bold mb-2">
                Welcome, {{ auth()->user()->name }}!
            </h1>

            <p class="text-body-secondary mb-0">
                Register and manage your courses from this dashboard.
            </p>
        </div>

        <!-- Success message -->
        @if (session('success'))
            <div class="alert alert-success shadow-sm" role="status">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form and table columns -->
        <div class="row g-4 align-items-start">

            <!-- Left column: registration / edit form -->
            <div class="col-12 col-xl-4">

                <section class="card border-0 shadow-sm rounded-3"
                         aria-labelledby="course-form-title">

                    <div class="card-header bg-white p-4">
                        <h2 id="course-form-title"
                            class="h5 fw-bold text-primary mb-2">

                            {{ $editing ? 'Edit Course' : 'Register a Course' }}

                        </h2>

                        <p class="small text-body-secondary mb-0">
                            Fields marked * are required.
                        </p>
                    </div>

                    <div class="card-body p-4">

                        <!-- Validation notice -->
                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                Please correct the highlighted fields below.
                            </div>
                        @endif

                        <form
                            method="POST"
                            action="{{ $editing
                                ? route('courses.update', $editing->id)
                                : route('courses.store') }}"
                        >
                            @csrf

                            @if ($editing)
                                @method('PUT')
                            @endif

                            <!-- Course code -->
                            <div class="mb-3">
                                <label for="course_code"
                                       class="form-label fw-semibold">
                                    Course Code *
                                </label>

                                <input
                                    type="text"
                                    id="course_code"
                                    name="course_code"
                                    class="form-control @error('course_code') is-invalid @enderror"
                                    value="{{ old('course_code', $editing?->course_code) }}"
                                    maxlength="20"
                                    required
                                    @error('course_code')
                                        aria-invalid="true"
                                        aria-describedby="course_code_error"
                                    @enderror
                                >

                                @error('course_code')
                                    <div id="course_code_error"
                                         class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Course name -->
                            <div class="mb-3">
                                <label for="course_name"
                                       class="form-label fw-semibold">
                                    Course Name *
                                </label>

                                <input
                                    type="text"
                                    id="course_name"
                                    name="course_name"
                                    class="form-control @error('course_name') is-invalid @enderror"
                                    value="{{ old('course_name', $editing?->course_name) }}"
                                    maxlength="150"
                                    required
                                    @error('course_name')
                                        aria-invalid="true"
                                        aria-describedby="course_name_error"
                                    @enderror
                                >

                                @error('course_name')
                                    <div id="course_name_error"
                                         class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Credit hours -->
                            <div class="mb-3">
                                <label for="credit_hours"
                                       class="form-label fw-semibold">
                                    Credit Hours *
                                </label>

                                <input
                                    type="number"
                                    id="credit_hours"
                                    name="credit_hours"
                                    class="form-control @error('credit_hours') is-invalid @enderror"
                                    value="{{ old('credit_hours', $editing?->credit_hours) }}"
                                    min="3"
                                    max="9"
                                    step="1"
                                    required
                                    @error('credit_hours')
                                        aria-invalid="true"
                                        aria-describedby="credit_hours_error"
                                    @enderror
                                >

                                @error('credit_hours')
                                    <div id="credit_hours_error"
                                         class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Semester -->
                            <div class="mb-4">
                                <label for="semester"
                                       class="form-label fw-semibold">
                                    Semester *
                                </label>

                                <select
                                    id="semester"
                                    name="semester"
                                    class="form-select @error('semester') is-invalid @enderror"
                                    required
                                    @error('semester')
                                        aria-invalid="true"
                                        aria-describedby="semester_error"
                                    @enderror
                                >
                                    <option value="">
                                        Select semester
                                    </option>

                                    @foreach (['Spring 2026', 'Fall 2026'] as $term)
                                        <option
                                            value="{{ $term }}"
                                            @selected(
                                                old('semester', $editing?->semester)
                                                === $term
                                            )
                                        >
                                            {{ $term }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('semester')
                                    <div id="semester_error"
                                         class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Form buttons -->
                            <div class="d-flex flex-wrap gap-2">

                                <button type="submit" class="btn btn-primary">
                                    {{ $editing ? 'Save Changes' : 'Register Course' }}
                                </button>

                                @if ($editing)
                                    <a href="{{ route('dashboard') }}"
                                       class="btn btn-outline-secondary">
                                        Cancel
                                    </a>
                                @endif

                            </div>

                        </form>

                    </div>
                </section>

            </div>

            <!-- Right column: registered courses -->
            <div class="col-12 col-xl-8">

                <section class="card border-0 shadow-sm rounded-3"
                         aria-labelledby="courses-table-title">

                    <div class="card-header bg-white p-4">

                        <div class="d-flex align-items-center gap-2 mb-2">
                            <h2 id="courses-table-title"
                                class="h5 fw-bold text-primary mb-0">
                                My Registered Courses
                            </h2>

                            <span class="badge text-bg-primary rounded-pill">
                                {{ $courses->total() }}
                            </span>
                        </div>

                        <p class="small text-body-secondary mb-0">
                            View details, edit information, or delete a course.
                        </p>

                    </div>

                    <div class="card-body p-0">

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">

                                <caption class="visually-hidden">
                                    Courses registered by the signed-in user.
                                </caption>

                                <thead class="table-light">
                                    <tr>
                                        <th scope="col" class="ps-4 py-3">
                                            Code / Course
                                        </th>

                                        <th scope="col"
                                            class="text-center py-3">
                                            Credits
                                        </th>

                                        <th scope="col" class="py-3">
                                            Semester
                                        </th>

                                        <th scope="col"
                                            class="text-end pe-4 py-3">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($courses as $course)

                                        <tr class="{{ $editing?->id === $course->id
                                            ? 'table-warning'
                                            : '' }}">

                                            <td class="ps-4 py-3">
                                                <div class="fw-semibold">
                                                    {{ $course->course_code }}
                                                </div>

                                                <div class="small text-body-secondary text-break">
                                                    {{ $course->course_name }}
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                {{ $course->credit_hours }}
                                            </td>

                                            <td class="text-nowrap">
                                                {{ $course->semester }}
                                            </td>

                                            <td class="pe-4">
                                                <div class="d-flex align-items-center justify-content-end gap-2">

                                                    <!-- View -->
                                                    <a
                                                        href="{{ route('courses.show', $course->id) }}"
                                                        class="btn btn-sm btn-outline-primary"
                                                    >
                                                        View
                                                    </a>

                                                    <!-- Edit -->
                                                    <a
                                                        href="{{ route('courses.edit', $course->id) }}"
                                                        class="btn btn-sm btn-primary"
                                                    >
                                                        Edit
                                                    </a>

                                                    <!-- Delete -->
                                                    <form
                                                        method="POST"
                                                        action="{{ route('courses.destroy', $course->id) }}"
                                                        class="m-0"
                                                        onsubmit="return confirm('Delete this course? This action cannot be undone.');"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="btn btn-sm btn-danger"
                                                        >
                                                            Delete
                                                        </button>
                                                    </form>

                                                </div>
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="4"
                                                class="text-center text-body-secondary p-5">

                                                <p class="fw-semibold mb-1">
                                                    No courses registered yet.
                                                </p>

                                                <p class="small mb-0">
                                                    Use the form to register your first course.
                                                </p>

                                            </td>
                                        </tr>

                                    @endforelse
                                </tbody>

                            </table>
                        </div>

                    </div>
                    @if ($courses->hasPages())
                    <div class="card-footer bg-white px-4 py-3">
                    {{ $courses->links('pagination::bootstrap-5') }}
                    </div>
                    @endif
                </section>

            </div>

        </div>

        <!-- Selected course details -->
        @if ($viewing)

            <section class="card border-0 shadow-sm rounded-3 mt-4"
                     aria-labelledby="course-details-title">

                <div class="card-header bg-white p-4">
                    <h2 id="course-details-title"
                        class="h5 fw-bold text-primary mb-0">
                        Course Details
                    </h2>
                </div>

                <div class="card-body p-4">

                    <dl class="row mb-4">

                        <dt class="col-sm-3">
                            Course Code
                        </dt>
                        <dd class="col-sm-9">
                            {{ $viewing->course_code }}
                        </dd>

                        <dt class="col-sm-3">
                            Course Name
                        </dt>
                        <dd class="col-sm-9 text-break">
                            {{ $viewing->course_name }}
                        </dd>

                        <dt class="col-sm-3">
                            Credit Hours
                        </dt>
                        <dd class="col-sm-9">
                            {{ $viewing->credit_hours }}
                        </dd>

                        <dt class="col-sm-3">
                            Semester
                        </dt>
                        <dd class="col-sm-9">
                            {{ $viewing->semester }}
                        </dd>

                        <dt class="col-sm-3">
                            Registered On
                        </dt>
                        <dd class="col-sm-9">
                            {{ $viewing->created_at?->format('d M Y, H:i') ?? '-' }}
                        </dd>

                    </dl>

                    <div class="d-flex flex-wrap gap-2">

                        <a
                            href="{{ route('courses.edit', $viewing->id) }}"
                            class="btn btn-primary"
                        >
                            Edit This Course
                        </a>

                        <a
                            href="{{ route('dashboard') }}"
                            class="btn btn-outline-secondary"
                        >
                            Close Details
                        </a>

                    </div>

                </div>
            </section>

        @endif

    </main>

</body>
</html>