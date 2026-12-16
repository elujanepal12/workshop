<x-layouts.app title="Students">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Students</h1>
            <p class="text-sm text-gray-500">Manage all enrolled students.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
            + Create Student
        </a>
    </div>

    <div class="mb-4">
        <label for="student-search" class="block text-sm font-medium text-gray-700 mb-1">Search Students</label>
        <input type="search" id="student-search" placeholder="Search by student name..."
               class="block w-full sm:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-100">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>
    </div>

    <div id="student-pagination" class="flex items-center justify-center gap-3 mt-4">
        <button type="button" id="student-previous" disabled
                class="px-3 py-1.5 bg-gray-200 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
            Previous
        </button>
        <span id="student-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next"
                class="px-3 py-1.5 bg-gray-200 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
            Next
        </button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage    = 1;
        let studentController  = null;
        let studentSearchTimeout;

        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearch    = document.querySelector('#student-search');

        function buildStudentRows(data) {
            if (data.students.length === 0) {
                return `<tr><td colspan="5" class="px-4 py-3 text-gray-500">No students found.</td></tr>`;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            return data.students.map(student => `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap">${student.id}</td>
                    <td class="px-4 py-3">${student.name}</td>
                    <td class="px-4 py-3">${student.email}</td>
                    <td class="px-4 py-3">${student.phone}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <a href="/students/${student.id}" class="inline-flex items-center px-3 py-1.5 bg-gray-200 text-gray-800 text-xs font-medium rounded-md hover:bg-gray-300 mr-1">View</a>
                        <a href="/students/${student.id}/edit" class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 mr-1">Edit</a>
                        <form action="/students/${student.id}" method="POST" class="inline"
                              onSubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded-md hover:bg-red-700 cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled     = currentPage === lastPage;
            document.querySelector('#student-page').textContent  = `Page ${currentPage}`;
        }

        async function loadStudents(page = 1) {
            if (studentController) studentController.abort();
            studentController = new AbortController();

            const search = studentSearch.value.trim();
            const params = new URLSearchParams({ page });
            if (search) params.set('search', search);

            const url = `/students/data?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) throw new Error(`Server error: ${response.status}`);

                const data = await response.json();
                studentTableBody.innerHTML = buildStudentRows(data);
                currentStudentPage = data.current_page;
                lastStudentPage    = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') return;
                console.error('Load failed:', error);
                studentTableBody.innerHTML =
                    `<tr><td colspan="5" class="px-4 py-3 text-gray-500">Failed to load students. Please try again.</td></tr>`;
            }
        }

        document.addEventListener('DOMContentLoaded', () => loadStudents(1));

        document.querySelector('#student-next').addEventListener('click', () => {
            if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1);
        });

        document.querySelector('#student-previous').addEventListener('click', () => {
            if (currentStudentPage > 1) loadStudents(currentStudentPage - 1);
        });

        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
</x-layouts.app>