<x-layouts.app title="Course Details">

    <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-900">Course Details</h1>

    <div class="mb-6 max-w-3xl divide-y divide-slate-200 rounded-xl border border-slate-200 bg-white px-6 shadow-sm">

        <p class="py-4 text-sm text-slate-600">
            <strong class="mr-2 font-semibold text-slate-900">ID:</strong>
            {{ $course->id }}
        </p>

        <p class="py-4 text-sm text-slate-600">
            <strong class="mr-2 font-semibold text-slate-900">Name:</strong>
            {{ $course->name }}
        </p>

        <p class="py-4 text-sm text-slate-600">
            <strong class="mr-2 font-semibold text-slate-900">Description:</strong>
            {{ $course->description ?? 'No description available' }}
        </p>

        <p class="py-4 text-sm text-slate-600">
            <strong class="mr-2 font-semibold text-slate-900">Duration:</strong>
            {{ $course->duration }} weeks
        </p>

        <p class="py-4 text-sm text-slate-600">
            <strong class="mr-2 font-semibold text-slate-900">Fee:</strong>
            {{ number_format((float) $course->fee, 2) }}
        </p>

        <p class="py-4 text-sm text-slate-600">
            <strong class="mr-2 font-semibold text-slate-900">Difficulty:</strong>
            {{ $course->difficulty }}
        </p>

        <p class="py-4 text-sm text-slate-600">
            <strong class="mr-2 font-semibold text-slate-900">Active:</strong>
            {{ $course->is_active ? 'Yes' : 'No' }}
        </p>

    </div>

    <a href="{{ route('courses.edit', $course) }}" class="mr-2 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
        Edit Course
    </a>

    <a href="{{ route('courses.index') }}" class="inline-flex items-center rounded-lg bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
        Back
    </a>

</x-layouts.app>