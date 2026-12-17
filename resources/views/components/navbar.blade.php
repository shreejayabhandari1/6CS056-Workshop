
<nav class="bg-gray-900 text-white shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4
                flex flex-col gap-4 md:flex-row
                md:items-center md:justify-between">

        <a href="{{ url('/') }}"
           class="text-xl font-bold tracking-tight">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2">

            @guest

                <a href="{{ route('register') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}">
                    Login
                </a>

            @endguest

            @auth

                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">
                    Students
                </a>

                <span class="text-sm text-gray-300 px-3 py-2">
                    {{ auth()->user()->name }}
                    ({{ auth()->user()->role }})
                </span>

                <form action="{{ route('logout') }}" method="POST">

                    @csrf

                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700
                                   text-white px-4 py-2 rounded-md
                                   cursor-pointer">
                        Log Out
                    </button>

                </form>

            @endauth

        </div>

    </div>

</nav>
