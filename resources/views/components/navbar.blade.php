
<nav class="border-b border-slate-200 bg-white shadow-sm">

    <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
        <a href="/" class="text-xl font-extrabold tracking-tight text-slate-900 hover:text-indigo-700">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-4 text-sm font-medium text-slate-600">
            @guest
                <a class="hover:text-indigo-700" href="{{ route('register') }}">Register</a>
                <a class="hover:text-indigo-700" href="{{ route('login') }}">Login</a>
            @endguest

            @auth
                <a class="hover:text-indigo-700" href="{{ route('courses.index') }}">Courses</a>
                <a class="hover:text-indigo-700" href="{{ route('students.index') }}">Students</a>

                <span class="text-slate-500">
                    {{ Auth::user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>

</nav>
