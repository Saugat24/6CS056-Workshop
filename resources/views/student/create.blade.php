<x-layouts.app title="Create Student">

    <h1>Create Student</h1>

    @php
        $student = new \App\Models\Student();
    @endphp

    <form action="{{ route('students.store') }}" method="POST">

        @csrf

        <x-students.form :student="$student" />

        <button type="submit" class="btn">
            Create Student
        </button>

        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</x-layouts.app>