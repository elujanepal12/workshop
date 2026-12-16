<x-layouts.app :title="$student->name">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-2xl font-semibold text-gray-900 mb-6">{{ $student->name }}</h1>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500">ID</p>
                    <p class="text-base font-medium text-gray-900">{{ $student->id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="text-base font-medium text-gray-900">{{ $student->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="text-base font-medium text-gray-900">{{ $student->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Phone</p>
                    <p class="text-base font-medium text-gray-900">{{ $student->phone }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">Address</p>
                    <p class="text-base text-gray-900">{{ $student->address ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Date of Birth</p>
                    <p class="text-base font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Age</p>
                    <p class="text-base font-medium text-gray-900">{{ $student->age ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Created</p>
                    <p class="text-base font-medium text-gray-900">{{ $student->created_at }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Updated</p>
                    <p class="text-base font-medium text-gray-900">{{ $student->updated_at }}</p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-6">
                <a href="{{ route('students.edit', $student) }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                    Edit this student
                </a>
                <a href="{{ route('students.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-300">
                    Back to Students
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>