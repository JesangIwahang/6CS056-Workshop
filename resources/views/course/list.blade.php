<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    <div class="form-group search-box">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name...">
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>Rs. {{ number_format($course->fee, 2, '.', '') }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}">
                            Edit
                        </a>

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    let searchTimeout;
    let searchController = null;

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

    function buildTableRow(course) {
        const url = `/courses/${course.id}`;

        return `
            <tr>
                <td>${course.id}</td>
                <td>${escapeHtml(course.name)}</td>
                <td>${course.duration} weeks</td>
                <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                <td>${escapeHtml(course.difficulty)}</td>
                <td>${course.is_active ? 'Yes' : 'No'}</td>
                <td>
                    <a href="${url}">View</a>
                    <a href="${url}/edit">Edit</a>
                    ${deleteForm(url)}
                </td>
            </tr>`;
    }

    function showMessage(message) {
        courseResults.innerHTML = `<tr><td colspan="7">${message}</td></tr>`;
    }

    async function searchCourses(search) {
        // Cancel the previous request so an old response cannot overwrite a new one.
        searchController?.abort();
        searchController = new AbortController();

        const params = new URLSearchParams({ search });

        try {
            const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                headers: { Accept: 'application/json' },
                signal: searchController.signal,
            });

            if (!response.ok) {
                throw new Error(`Server returned ${response.status}`);
            }

            const courses = await response.json();

            if (courses.length === 0) {
                showMessage('No courses found.');
                return;
            }

            courseResults.innerHTML = courses.map(buildTableRow).join('');
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);
            showMessage('Could not load courses. Please try again.');
        }
    }

    // Debounce: wait until the user pauses typing.
    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => searchCourses(this.value), 300);
    });
</script>

</x-layouts.app>