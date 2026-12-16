<x-layouts.app title="Courses">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
            <p class="text-sm text-gray-500">Manage all training courses.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
            + Create Course
        </a>
    </div>

    <div class="mb-4">
        <label for="course-search" class="block text-sm font-medium text-gray-700 mb-1">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..."
               class="block w-full sm:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Code</th>
                        <th class="px-4 py-3 font-semibold">Credits</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-100">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->id }}</td>
                            <td class="px-4 py-3">{{ $course->name }}</td>
                            <td class="px-4 py-3">{{ $course->code }}</td>
                            <td class="px-4 py-3">{{ $course->credits }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="{{ route('courses.show', $course) }}"
                                   class="inline-flex items-center px-3 py-1.5 bg-gray-200 text-gray-800 text-xs font-medium rounded-md hover:bg-gray-300 mr-1">View</a>
                                <a href="{{ route('courses.edit', $course) }}"
                                   class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 mr-1">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-3 text-gray-500">No courses yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap">${course.id}</td>
                    <td class="px-4 py-3">${course.name}</td>
                    <td class="px-4 py-3">${course.code}</td>
                    <td class="px-4 py-3">${course.credits}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <a href="/courses/${course.id}" class="inline-flex items-center px-3 py-1.5 bg-gray-200 text-gray-800 text-xs font-medium rounded-md hover:bg-gray-300 mr-1">View</a>
                        <a href="/courses/${course.id}/edit" class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 mr-1">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline"
                            onSubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded-md hover:bg-red-700 cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseController) courseController.abort();
            courseController = new AbortController();

            const params = new URLSearchParams({ search });
            const url = `/courses/search?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal,
                });

                if (!response.ok) throw new Error(`Server error: ${response.status}`);

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `<tr><td colspan="5" class="px-4 py-3 text-gray-500">No courses found.</td></tr>`;
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') return;
                console.error('Search failed:', error);
                courseResults.innerHTML = `<tr><td colspan="5" class="px-4 py-3 text-gray-500">Something went wrong.</td></tr>`;
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });
    </script>
</x-layouts.app>