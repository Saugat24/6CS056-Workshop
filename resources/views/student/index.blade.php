
<x-layouts.app title="Students">

    <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-900">Students</h1>

    <a href="{{ route('students.create') }}" class="mb-6 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
        Add Student
    </a>

    <div class="mb-6 mt-6 max-w-md">
        <label for="student-search" class="mb-2 block text-sm font-medium text-slate-700">Search Students</label>

        <input type="search" id="student-search" placeholder="Search students..."
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">ID</th>
                    <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Name</th>
                    <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Email</th>
                    <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Phone</th>
                    <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body">
                {{-- Students loaded using Fetch API --}}
                <tr>
                    <td class="px-4 py-8 text-center text-sm text-slate-500" colspan="5">Loading students...</td>
                </tr>
            </tbody>
        </table>

        {{-- Pagination --}}
    </div>
    <div id="student-pagination" class="mt-6 flex flex-wrap items-center gap-3">

            <button
                type="button"
                id="student-previous"
                class="min-w-24 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-500"
                disabled
            >
                Previous
            </button>

            <span id="student-page" class="text-sm font-medium text-slate-600">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                class="min-w-24 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-500"
                disabled
            >
                Next
            </button>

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
                        <td class="px-4 py-8 text-center text-sm text-slate-500" colspan="5">No students found.</td>
                    </tr>
                `;

                tableBody.innerHTML = studentTableRows;

                return;
            }

            data.students.forEach(student => {

                studentTableRows += `
                    <tr class="divide-x divide-slate-100">
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">${student.id}</td>

                        <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-slate-900">${escapeHTML(student.name)}</td>

                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">${escapeHTML(student.email)}</td>

                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">${escapeHTML(student.phone)}</td>

                        <td class="whitespace-nowrap px-4 py-3">
                          <div class="flex items-center gap-3 text-sm font-medium">
                            <a class="text-indigo-600 hover:text-indigo-800" href="/students/${student.id}">
                                View
                            </a>

                            <a class="text-indigo-600 hover:text-indigo-800" href="/students/${student.id}/edit">
                                Edit
                            </a>
                          </div>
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
                        <td class="px-4 py-8 text-center text-sm text-red-600" colspan="5">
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
