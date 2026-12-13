
<x-layouts.app title="Register">

    <h1>Register</h1>

    {{-- Display validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label>Name:</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Password:</label>
            <input
                type="password"
                name="password"
                required
            >
        </div>

        <div class="form-group">
            <label>Confirm Password:</label>
            <input
                type="password"
                name="password_confirmation"
                required
            >
        </div>

        <button type="submit" class="btn">Register</button>
    </form>

    <p>
        Already have an account?
        <a href="{{ route('login') }}">Login</a>
    </p>

</x-layouts.app>
