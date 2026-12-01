
<x-layouts.app title="Login">

    <div class="card" style="max-width: 500px; margin: 40px auto;">

        <h1>Welcome Back</h1>
        <p>Login to your Training Institute account.</p>

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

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

            <button type="submit">Login</button>
        </form>

        <p style="margin-top: 20px;">
            Don't have an account?
            <a href="{{ route('register') }}">Register here</a>
        </p>

    </div>

</x-layouts.app>
