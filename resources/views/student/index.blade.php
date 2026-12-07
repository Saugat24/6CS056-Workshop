
<x-layouts.app title="Students">

    <div class="container">

        <h1>Students</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('students.create') }}" class="btn">
            Add Student
        </a>

        {{-- Student search --}}
        <div class="form-group">
            <label for="student-search">Search Students</label>

            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
            >
        </div>

        {{-- Student table --}}
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body">
                {{-- Students loaded using Fetch API --}}
                <tr>
                    <td colspan="5">Loading students...</td>
                </tr>
            </tbody>
        </table>

        {{-- Pagination --}}
        <div id="student-pagination">

            <button
                type="button"
                id="student-previous"
                disabled
            >
                Previous
            </button>

            <span id="student-page">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                disabled
            >
                Next
            </button>

        </div>

    </div>

    {{-- Student Search and Pagination JavaScript --}}
    <script>

        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;

        // Abort controller
        let studentController = null;

        // Debounce timeout
        let studentSearchTimeout = null;


        // Escape HTML
        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);
        }


        // Render student rows
        function renderStudents(data) {

            const tableBody = document.querySelector(
                '#student-table-body'
            );

            let studentTableRows = '';

            if (data.students.length === 0) {

                studentTableRows = `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;

                tableBody.innerHTML = studentTableRows;

                return;
            }

            data.students.forEach(student => {

                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>

                        <td>${escapeHTML(student.name)}</td>

                        <td>${escapeHTML(student.email)}</td>

                        <td>${escapeHTML(student.phone)}</td>

                        <td>
                            <a href="/students/${student.id}">
                                View
                            </a>

                            <a href="/students/${student.id}/edit">
                                Edit
                            </a>
                        </td>
                    </tr>
                `;

            });

            tableBody.innerHTML = studentTableRows;
        }


        // Update pagination buttons
        function updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        ) {

            const previousButton = document.querySelector(
                '#student-previous'
            );

            const nextButton = document.querySelector(
                '#student-next'
            );

            const pageLabel = document.querySelector(
                '#student-page'
            );

            // Disable Previous on first page
            previousButton.disabled =
                currentStudentPage === 1;

            // Disable Next on last page
            nextButton.disabled =
                currentStudentPage === lastStudentPage;

            // Display current page
            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;
        }


        // Load students using Fetch
        async function loadStudents(page = 1) {

            const search = document.querySelector(
                '#student-search'
            ).value;

            // Abort previous request
            if (studentController) {
                studentController.abort();
            }

            // Create new controller
            studentController = new AbortController();

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            try {

                const response = await fetch(
                    `{{ route('students.data') }}?${params.toString()}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        },

                        signal: studentController.signal
                    }
                );

                // Check response
                if (!response.ok) {
                    throw new Error('Unable to load students.');
                }

                // Convert response to JSON
                const data = await response.json();

                // Render students
                renderStudents(data);

                // Update pagination state
                currentStudentPage = data.current_page;

                lastStudentPage = data.last_page;

                // Update pagination controls
                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                document.querySelector(
                    '#student-table-body'
                ).innerHTML = `
                    <tr>
                        <td colspan="5">
                            Unable to load students.
                            Please try again.
                        </td>
                    </tr>
                `;
            }
        }


        // Initial page load
        document.addEventListener('DOMContentLoaded', function () {

            loadStudents(1);

        });


        // Next button
        document.querySelector(
            '#student-next'
        ).addEventListener('click', function () {

            if (currentStudentPage < lastStudentPage) {

                loadStudents(currentStudentPage + 1);

            }

        });


        // Previous button
        document.querySelector(
            '#student-previous'
        ).addEventListener('click', function () {

            if (currentStudentPage > 1) {

                loadStudents(currentStudentPage - 1);

            }

        });


        // Debounced student search
        document.querySelector(
            '#student-search'
        ).addEventListener('input', function () {

            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(function () {

                // Search always starts at page 1
                loadStudents(1);

            }, 400);

        });

    </script>

</x-layouts.app>
