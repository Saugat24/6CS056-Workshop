<x-layouts.app title="Create Course">

    <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-900">Create Course</h1>

    <form action="{{ route('courses.store') }}" method="POST" class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

        @csrf

        @include('course._form')

        <button type="submit" class="mr-2 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
            Create Course
        </button>

        <a href="{{ route('courses.index') }}" class="inline-flex items-center rounded-lg bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
            Cancel
        </a>

    </form>

</x-layouts.app>