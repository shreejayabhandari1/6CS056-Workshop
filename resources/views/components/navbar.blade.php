<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container flex-wrap">
        <a class="navbar-brand" href="{{ url('/') }}">Training Institute</a>
        <div class="navbar-nav align-items-center flex-wrap">
            @guest
                <a class="nav-link" href="{{ route('register') }}">Register</a>
                <a class="nav-link" href="{{ route('login') }}">Login</a>
            @endguest
            @auth
                <a class="nav-link" href="{{ route('courses.index') }}">Courses</a>
                <a class="nav-link" href="{{ route('students.index') }}">Students</a>
                <span class="navbar-text mx-3">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button class="btn btn-outline-light btn-sm" type="submit">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
