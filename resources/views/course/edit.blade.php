<x-layouts.app title="Edit Course">
    <div class="w-full max-w-2xl mx-auto">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <h1 class="text-2xl font-semibold text-gray-900 mb-6">
                Edit Course: {{ $course->name }}
            </h1>

            <form action="{{ route('courses.update', $course) }}" method="POST">
                @csrf
                @method('PUT')
                <x-courses.form :course="$course" />

                <div class="flex flex-col sm:flex-row gap-3 mt-6">
                    <button type="submit"
                            class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 cursor-pointer">
                        Update Course
                    </button>
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-300">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>