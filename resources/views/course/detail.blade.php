<x-layouts.app :title="$course->name">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-2xl font-semibold text-gray-900 mb-6">{{ $course->name }}</h1>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500">ID</p>
                    <p class="text-base font-medium text-gray-900">{{ $course->id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="text-base font-medium text-gray-900">{{ $course->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Code</p>
                    <p class="text-base font-medium text-gray-900">{{ $course->code }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Credits</p>
                    <p class="text-base font-medium text-gray-900">{{ $course->credits }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">Description</p>
                    <p class="text-base text-gray-900">{{ $course->description ?? '—' }}</p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-6">
                <a href="{{ route('courses.edit', $course) }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                    Edit
                </a>
                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-300">
                    Back
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>