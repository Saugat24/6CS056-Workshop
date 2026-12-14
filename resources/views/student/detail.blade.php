<x-layouts.app title="Student Details">

    <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-900">Student Details</h1>

    <div class="mb-6 max-w-3xl divide-y divide-slate-200 rounded-xl border border-slate-200 bg-white px-6 shadow-sm">

        <p class="py-4 text-sm text-slate-600">
            <strong class="mr-2 font-semibold text-slate-900">ID:</strong>
            {{ $student->id }}
        </p>

        <p class="py-4 text-sm text-slate-600">
            <strong class="mr-2 font-semibold text-slate-900">Name:</strong>
            {{ $student->name }}
        </p>

        <p class="py-4 text-sm text-slate-600">
            <strong class="mr-2 font-semibold text-slate-900">Email:</strong>
            {{ $student->email }}
        </p>

        <p class="py-4 text-sm text-slate-600">
            <strong class="mr-2 font-semibold text-slate-900">Phone:</strong>
            {{ $student->phone }}
        </p>

        <p class="py-4 text-sm text-slate-600">
            <strong class="mr-2 font-semibold text-slate-900">Address:</strong>
            {{ $student->address ?? 'Not provided' }}
        </p>

        <p class="py-4 text-sm text-slate-600">
            <strong class="mr-2 font-semibold text-slate-900">Date of Birth:</strong>
            {{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}
        </p>

        <p class="py-4 text-sm text-slate-600">
            <strong class="mr-2 font-semibold text-slate-900">Age:</strong>
            {{ $student->age ?? 'Not available' }}
        </p>

    </div>

    <a href="{{ route('students.edit', $student) }}" class="mr-2 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
        Edit Student
    </a>

    <a href="{{ route('students.index') }}" class="inline-flex items-center rounded-lg bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
        Back
    </a>

</x-layouts.app>