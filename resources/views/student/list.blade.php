<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group search-box">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students...">
    </div>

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
            {{-- Students are loaded using the Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" class="btn" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" class="btn" id="student-next" disabled>Next</button>
    </div>

<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentTimeout;

    // Stops names containing HTML from being run as code.
    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML.replace(/"/g, '&quot;');
    }

    function deleteForm(url) {
        const token = document.querySelector('meta[name="csrf-token"]').content;

        return `
            <form action="${url}" method="POST" class="inline-form"
                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                <input type="hidden" name="_token" value="${token}">
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="btn">Delete</button>
            </form>`;
    }

    function showStudentMessage(message) {
        document.querySelector('#student-table-body').innerHTML =
            `<tr><td colspan="5">${message}</td></tr>`;
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            showStudentMessage('No students found.');
            return;
        }

        document.querySelector('#student-table-body').innerHTML = data.students.map(student => {
            const url = `/students/${student.id}`;

            return `
                <tr>
                    <td>${student.id}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="${url}">View</a>
                        <a href="${url}/edit">Edit</a>
                        ${deleteForm(url)}
                    </td>
                </tr>`;
        }).join('');
    }

    function updateStudentPagination(currentPage, lastPage) {
        document.querySelector('#student-previous').disabled = currentPage === 1;
        document.querySelector('#student-next').disabled = currentPage === lastPage;
        document.querySelector('#student-page').textContent = `Page ${currentPage}`;
    }

    async function loadStudents(page = 1) {
        studentController?.abort();
        studentController = new AbortController();

        const params = new URLSearchParams({
            search: document.querySelector('#student-search').value.trim(),
            page,
        });

        try {
            const response = await fetch(`{{ route('students.data') }}?${params}`, {
                headers: { Accept: 'application/json' },
                signal: studentController.signal,
            });

            if (!response.ok) {
                throw new Error(`Server returned ${response.status}`);
            }

            const data = await response.json();

            renderStudents(data);
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);
            showStudentMessage('Could not load students. Please try again.');
        }
    }

    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    // A new search always starts from page 1.
    document.querySelector('#student-search').addEventListener('input', function () {
        clearTimeout(studentTimeout);
        studentTimeout = setTimeout(() => loadStudents(1), 300);
    });

    document.addEventListener('DOMContentLoaded', () => loadStudents(1));
</script>

</x-layouts.app>
