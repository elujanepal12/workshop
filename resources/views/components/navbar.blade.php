<nav class="bg-gray-900 text-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <a href="/" class="text-xl font-bold tracking-tight">Training Institute</a>

        <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4">
            @guest
                <a href="/register"
                   class="px-3 py-1.5 rounded-md text-gray-300 hover:bg-gray-700 {{ request()->is('register') ? 'bg-gray-700 text-white' : '' }}">
                    Register
                </a>
                <a href="/login"
                   class="px-3 py-1.5 rounded-md text-gray-300 hover:bg-gray-700 {{ request()->is('login') ? 'bg-gray-700 text-white' : '' }}">
                    Login
                </a>
            @endguest

            @auth
                <a href="/courses"
                   class="px-3 py-1.5 rounded-md text-gray-300 hover:bg-gray-700 {{ request()->is('courses*') ? 'bg-gray-700 text-white' : '' }}">
                    Courses
                </a>
                <a href="/students"
                   class="px-3 py-1.5 rounded-md text-gray-300 hover:bg-gray-700 {{ request()->is('students*') ? 'bg-gray-700 text-white' : '' }}">
                    Students
                </a>

                <form method="POST" action="/logout" class="inline">
                    @csrf
                    <button type="submit"
                            class="px-3 py-1.5 rounded-md text-gray-300 hover:bg-gray-700 cursor-pointer">
                        Log Out
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>