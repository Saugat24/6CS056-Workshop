
<nav class="navbar">

    <div>
        <a href="/" style="font-size: 20px; font-weight: 800;">
            Training Institute
        </a>
    </div>

    <div>
        @guest
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('login') }}">Login</a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}">Courses</a>
            <a href="{{ route('students.index') }}">Students</a>

            <span style="margin-right: 15px;">
                {{ Auth::user()->name }}
            </span>

            <form action="{{ route('logout') }}" method="POST"
                  style="display: inline;">
                @csrf
                <button type="submit" class="btn-danger">
                    Logout
                </button>
            </form>
        @endauth
    </div>

</nav>
