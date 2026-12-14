<x-layouts.app title="Edit Student">

    <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-900">Edit Student</h1>

    <form action="{{ route('students.update', $student) }}" method="POST" class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

        @csrf

        @method('PUT')

        <x-students.form :student="$student" />

        <button type="submit" class="mr-2 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
            Update Student
        </button>

        <a href="{{ route('students.show', $student) }}" class="inline-flex items-center rounded-lg bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
            Cancel
        </a>

    </form>

</x-layouts.app>