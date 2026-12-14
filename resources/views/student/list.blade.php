
<x-layouts.app title="Students">

    <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-900">Students</h1>

    <div class="mb-6">
        <a href="{{ route('students.create') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
            Create Student
        </a>
    </div>

    <div class="mb-6 max-w-md">
        <h2 class="mb-2 text-sm font-medium text-slate-700">Search Students</h2>

        <input
            type="text"
            id="studentSearch"
            placeholder="Search by name, email or phone..."
            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
        >
    </div>

    <p id="loadingMessage" class="mb-4 text-sm text-slate-500" role="status">Loading students...</p>
    <p id="errorMessage" class="mb-4 hidden text-sm text-red-600" role="alert"></p>
    <p id="emptyMessage" class="mb-4 hidden text-sm text-slate-500">No students found.</p>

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

        <tbody id="studentsTableBody">
        </tbody>
      </table>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-3">
        <button type="button" id="previousButton" class="min-w-24 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-500" disabled>
            Previous
        </button>

        <span id="pageNumber" class="text-sm font-medium text-slate-600">Page 1</span>

        <button type="button" id="nextButton" class="min-w-24 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-500" disabled>
            Next
        </button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const dataUrl = @json(route('students.data'));

            const searchInput = document.getElementById('studentSearch');
            const tableBody = document.getElementById('studentsTableBody');
            const loadingMessage = document.getElementById('loadingMessage');
            const errorMessage = document.getElementById('errorMessage');
            const emptyMessage = document.getElementById('emptyMessage');
            const previousButton = document.getElementById('previousButton');
            const nextButton = document.getElementById('nextButton');
            const pageNumber = document.getElementById('pageNumber');

            let currentPage = 1;
            let lastPage = 1;
            let searchTimer = null;
            let activeController = null;

            async function loadStudents(page = 1) {

                // Cancel the previous request
                if (activeController) {
                    activeController.abort();
                }

                activeController = new AbortController();

                loadingMessage.classList.remove('hidden');
                loadingMessage.textContent = 'Loading students...';

                errorMessage.textContent = '';
                errorMessage.classList.add('hidden');
                emptyMessage.classList.add('hidden');
                tableBody.innerHTML = '';

                const search = searchInput.value.trim();

                const url = new URL(dataUrl, window.location.origin);
                url.searchParams.set('search', search);
                url.searchParams.set('page', page);

                try {
                    const response = await fetch(url, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        signal: activeController.signal
                    });

                    if (!response.ok) {
                        throw new Error('Server returned status ' + response.status);
                    }

                    const result = await response.json();

                    currentPage = result.current_page;
                    lastPage = result.last_page;

                    if (!Array.isArray(result.students)) {
                        throw new Error('Invalid response received from server.');
                    }

                    loadingMessage.classList.add('hidden');

                    if (result.students.length === 0) {
                        emptyMessage.classList.remove('hidden');
                    } else {
                        result.students.forEach(student => {
                            const row = document.createElement('tr');
                            row.className = 'divide-x divide-slate-100';

                            const idCell = document.createElement('td');
                            idCell.className = 'whitespace-nowrap px-4 py-3 text-sm text-slate-600';
                            idCell.textContent = student.id;

                            const nameCell = document.createElement('td');
                            nameCell.className = 'whitespace-nowrap px-4 py-3 text-sm font-medium text-slate-900';
                            nameCell.textContent = student.name;

                            const emailCell = document.createElement('td');
                            emailCell.className = 'whitespace-nowrap px-4 py-3 text-sm text-slate-600';
                            emailCell.textContent = student.email;

                            const phoneCell = document.createElement('td');
                            phoneCell.className = 'whitespace-nowrap px-4 py-3 text-sm text-slate-600';
                            phoneCell.textContent = student.phone;

                            const actionsCell = document.createElement('td');
                            actionsCell.className = 'whitespace-nowrap px-4 py-3';
                            const actions = document.createElement('div');
                            actions.className = 'flex items-center gap-3 text-sm font-medium';

                            const viewLink = document.createElement('a');
                            viewLink.href = '/students/' + student.id;
                            viewLink.textContent = 'View';
                            viewLink.className = 'text-indigo-600 hover:text-indigo-800';

                            const editLink = document.createElement('a');
                            editLink.href = '/students/' + student.id + '/edit';
                            editLink.textContent = 'Edit';
                            editLink.className = 'text-indigo-600 hover:text-indigo-800';

                            actions.appendChild(viewLink);
                            actions.appendChild(editLink);
                            actionsCell.appendChild(actions);

                            row.appendChild(idCell);
                            row.appendChild(nameCell);
                            row.appendChild(emailCell);
                            row.appendChild(phoneCell);
                            row.appendChild(actionsCell);

                            tableBody.appendChild(row);
                        });
                    }

                    pageNumber.textContent = 'Page ' + currentPage + ' of ' + lastPage;

                    previousButton.disabled = currentPage <= 1;
                    nextButton.disabled = currentPage >= lastPage;

                } catch (error) {

                    if (error.name === 'AbortError') {
                        return;
                    }

                    loadingMessage.classList.add('hidden');
                    errorMessage.textContent =
                        'Unable to load students. ' + error.message;
                    errorMessage.classList.remove('hidden');
                }
            }

            // Debounced search
            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimer);

                searchTimer = setTimeout(function () {
                    loadStudents(1);
                }, 400);
            });

            previousButton.addEventListener('click', function () {
                if (currentPage > 1) {
                    loadStudents(currentPage - 1);
                }
            });

            nextButton.addEventListener('click', function () {
                if (currentPage < lastPage) {
                    loadStudents(currentPage + 1);
                }
            });

            // Load the first page when the page opens
            loadStudents(1);
        });
    </script>

</x-layouts.app>
