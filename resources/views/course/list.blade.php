
<x-layouts.app title="Courses">

    <div class="container">

        <h1>Courses</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('courses.create') }}" class="btn">
            Create Course
        </a>

        {{-- Course search --}}
        <div class="form-group">
            <label for="course-search">Search Courses</label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
            >
        </div>

        {{-- Course table --}}
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">

                @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }}</td>
                        <td>Rs. {{ number_format($course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>

                        <td>
                            <a href="{{ route('courses.show', $course) }}">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}">
                                Edit
                            </a>

                            <form
                                action="{{ route('courses.destroy', $course) }}"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this course?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6">No courses found.</td>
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
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHTML(course.name)}</td>
                    <td>${escapeHTML(course.duration)}</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHTML(course.difficulty)}</td>
                    <td>
                        <a href="/courses/${course.id}">View</a>

                        <a href="/courses/${course.id}/edit">Edit</a>

                        <form
                            action="/courses/${course.id}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this course?')"
                        >
                            <input type="hidden"
                                name="_token"
                                value="${csrfToken}">

                            <input type="hidden"
                                name="_method"
                                value="DELETE">

                            <button type="submit" class="btn-danger">
                                Delete
                            </button>
                        </form>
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
                            <td colspan="6">No courses found.</td>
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
                        <td colspan="6">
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
