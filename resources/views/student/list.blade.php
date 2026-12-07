
<x-layouts.app title="Students">

    <h1>Students</h1>

    <div style="margin-bottom: 25px;">
        <a href="{{ route('students.create') }}" class="btn">
            Create Student
        </a>
    </div>

    <div style="margin-bottom: 15px;">
        <h2>Search Students</h2>

        <input
            type="text"
            id="studentSearch"
            placeholder="Search by name, email or phone..."
            style="padding: 10px; width: 100%; max-width: 400px;"
        >
    </div>

    <p id="loadingMessage">Loading students...</p>
    <p id="errorMessage" style="color: red;"></p>
    <p id="emptyMessage" style="display: none;">No students found.</p>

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

        <tbody id="studentsTableBody">
        </tbody>
    </table>

    <div style="margin-top: 20px; display: flex; gap: 12px; align-items: center;">
        <button type="button" id="previousButton" disabled>
            Previous
        </button>

        <span id="pageNumber">Page 1</span>

        <button type="button" id="nextButton" disabled>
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

                loadingMessage.style.display = 'block';
                loadingMessage.textContent = 'Loading students...';

                errorMessage.textContent = '';
                emptyMessage.style.display = 'none';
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

                    loadingMessage.style.display = 'none';

                    if (result.students.length === 0) {
                        emptyMessage.style.display = 'block';
                    } else {
                        result.students.forEach(student => {
                            const row = document.createElement('tr');

                            const idCell = document.createElement('td');
                            idCell.textContent = student.id;

                            const nameCell = document.createElement('td');
                            nameCell.textContent = student.name;

                            const emailCell = document.createElement('td');
                            emailCell.textContent = student.email;

                            const phoneCell = document.createElement('td');
                            phoneCell.textContent = student.phone;

                            const actionsCell = document.createElement('td');

                            const viewLink = document.createElement('a');
                            viewLink.href = '/students/' + student.id;
                            viewLink.textContent = 'View';

                            const editLink = document.createElement('a');
                            editLink.href = '/students/' + student.id + '/edit';
                            editLink.textContent = 'Edit';
                            editLink.style.marginLeft = '12px';

                            actionsCell.appendChild(viewLink);
                            actionsCell.appendChild(editLink);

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

                    loadingMessage.style.display = 'none';
                    errorMessage.textContent =
                        'Unable to load students. ' + error.message;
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
