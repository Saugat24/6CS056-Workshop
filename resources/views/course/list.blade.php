
<x-layouts.app title="Courses">

    <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-900">Courses</h1>

    <a href="{{ route('courses.create') }}" class="mb-6 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
        Create Course
    </a>

    <div class="mb-6 mt-6 max-w-md">
        <label for="course-search" class="mb-2 block text-sm font-medium text-slate-700">Search Courses</label>

        <input type="search" id="course-search" placeholder="Search by course name..."
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr class="divide-x divide-slate-100">
                    <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">ID</th>
                    <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Name</th>
                    <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Duration</th>
                    <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Fee</th>
                    <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Difficulty</th>
                    <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">

                @forelse($courses as $course)
                    <tr class="divide-x divide-slate-100">
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">{{ $course->id }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-slate-900">{{ $course->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">{{ $course->duration }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">Rs. {{ number_format($course->fee, 2) }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">{{ $course->difficulty }}</td>

                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="flex items-center gap-3 text-sm font-medium">
                            <a class="text-indigo-600 hover:text-indigo-800" href="{{ route('courses.show', $course) }}">
                                View
                            </a>

                            <a class="text-indigo-600 hover:text-indigo-800" href="{{ route('courses.edit', $course) }}">
                                Edit
                            </a>

                            <form
                                action="{{ route('courses.destroy', $course) }}"
                                method="POST"
                                class="inline"
                                onsubmit="return confirm('Are you sure you want to delete this course?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                    Delete
                                </button>
                            </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td class="px-4 py-8 text-center text-sm text-slate-500" colspan="6">No courses found.</td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>

    {{-- Course Search JavaScript --}}
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);
        }

        function buildTableRow(course) {
            const csrfToken = @json(csrf_token());

            return `
                <tr class="divide-x divide-slate-100">
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">${course.id}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-slate-900">${escapeHTML(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">${escapeHTML(course.duration)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">${escapeHTML(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                      <div class="flex items-center gap-3 text-sm font-medium">
                        <a class="text-indigo-600 hover:text-indigo-800" href="/courses/${course.id}">View</a>

                        <a class="text-indigo-600 hover:text-indigo-800" href="/courses/${course.id}/edit">Edit</a>

                        <form
                            action="/courses/${course.id}"
                            method="POST"
                            class="inline"
                            onsubmit="return confirm('Are you sure you want to delete this course?')"
                        >
                            <input type="hidden"
                                name="_token"
                                value="${csrfToken}">

                            <input type="hidden"
                                name="_method"
                                value="DELETE">

                            <button type="submit" class="rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                Delete
                            </button>
                        </form>
                      </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {

            // Abort previous request
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search
            });

            try {
                const response = await fetch(
                    `{{ route('courses.search') }}?${params.toString()}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: courseController.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Unable to load courses.');
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td class="px-4 py-8 text-center text-sm text-slate-500" colspan="6">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                courseResults.innerHTML = `
                    <tr>
                        <td class="px-4 py-8 text-center text-sm text-red-600" colspan="6">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Debounced search
        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 400);

        });
    </script>

</x-layouts.app>
