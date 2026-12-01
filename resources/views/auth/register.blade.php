
<x-layouts.app title="Register">

    <div class="card" style="max-width: 500px; margin: 40px auto;">

        <h1>Create Account</h1>
        <p>Register for your Training Institute account.</p>

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <label>Full Name</label>
            <input type="text" name="name"
                   value="{{ old('name') }}" required>

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Email Address</label>
            <input type="email" name="email"
                   value="{{ old('email') }}" required>

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Password</label>
            <input type="password" name="password" required>

            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" required>

            <button type="submit">Register</button>
        </form>

        <p style="margin-top: 20px;">
            Already have an account?
            <a href="{{ route('login') }}">Login here</a>
        </p>

    </div>

</x-layouts.app>
