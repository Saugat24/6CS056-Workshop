@php
    $course = $course ?? new \App\Models\Course([
        'is_active' => true
    ]);
@endphp

<x-form-input
    name="name"
    label="Course Name"
    :value="$course->name"
    required
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description"
/>

<x-form-input
    name="duration"
    label="Duration (weeks)"
    type="number"
    min="1"
    :value="$course->duration"
    required
/>

<x-form-input
    name="fee"
    label="Fee"
    type="number"
    step="0.01"
    min="0"
    :value="$course->fee"
    required
/>

<div class="mb-5">

    <label for="difficulty" class="mb-2 block text-sm font-medium text-slate-700">Difficulty</label>

    <select id="difficulty" name="difficulty" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-slate-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

        @foreach(['Easy', 'Medium', 'Hard'] as $level)

            <option
                value="{{ $level }}"
                @selected(old('difficulty', $course->difficulty) == $level)
            >
                {{ $level }}
            </option>

        @endforeach

    </select>

    @error('difficulty')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror

</div>

<div class="mb-5">

    <input type="hidden" name="is_active" value="0">

    <input
        type="checkbox"
        id="is_active"
        name="is_active"
        value="1"
        class="mr-2 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
        @checked(old('is_active', $course->is_active))
    >

    <label for="is_active" class="inline text-sm font-medium text-slate-700">
        Active
    </label>

    @error('is_active')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror

</div>