<x-layouts.app title="Welcome">
    <section class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm sm:p-12">
        <h1 class="mb-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
            Welcome to Training Institute
        </h1>
        <p class="mb-8 text-lg text-slate-600">
            Manage your courses and students in one place.
        </p>
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('register') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                Create an account
            </a>
            <a href="{{ route('login') }}" class="inline-flex items-center rounded-lg bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                Login
            </a>
        </div>
    </section>
</x-layouts.app>
