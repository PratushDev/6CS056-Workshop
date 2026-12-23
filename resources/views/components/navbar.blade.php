<nav class="bg-gray-900 text-white" aria-label="Main navigation">
    <div class="mx-auto flex w-full max-w-6xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a class="text-lg font-semibold text-white hover:text-blue-200" href="{{ route('home') }}">Training Institute</a>
        @auth
            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <a class="{{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium" href="{{ route('courses.index') }}">Courses</a>
                <a class="{{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium" href="{{ route('students.index') }}">Students</a>
                <span class="px-2 text-sm text-gray-300">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white" type="submit">Log Out</button>
                </form>
            </div>
        @endauth
        @guest
            <div class="flex flex-wrap gap-2">
                <a class="{{ request()->routeIs('register') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium" href="{{ route('register') }}">Register</a>
                <a class="{{ request()->routeIs('login') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium" href="{{ route('login') }}">Login</a>
            </div>
        @endguest
    </div>
</nav>
