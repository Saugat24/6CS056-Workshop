
<x-layouts.app title="Register">

    <section class="mx-auto max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

        <h1 class="mb-2 text-3xl font-bold tracking-tight text-slate-900">Create Account</h1>
        <p class="mb-6 text-slate-600">Register for your Training Institute account.</p>

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Full Name</label>
            <input type="text" name="name"
                   id="name" value="{{ old('name') }}" required
                   class="mb-4 w-full rounded-lg border border-slate-300 px-3 py-2.5 shadow-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

            @error('name')
                <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email Address</label>
            <input type="email" name="email"
                   id="email" value="{{ old('email') }}" required
                   class="mb-4 w-full rounded-lg border border-slate-300 px-3 py-2.5 shadow-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

            @error('email')
                <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
            <input type="password" name="password" id="password" required
                   class="mb-4 w-full rounded-lg border border-slate-300 px-3 py-2.5 shadow-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

            @error('password')
                <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                   class="mb-4 w-full rounded-lg border border-slate-300 px-3 py-2.5 shadow-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Register
            </button>
        </form>

        <p class="mt-6 text-sm text-slate-600">
            Already have an account?
            <a class="font-semibold text-indigo-600 hover:text-indigo-800" href="{{ route('login') }}">Login here</a>
        </p>

    </section>

</x-layouts.app>
