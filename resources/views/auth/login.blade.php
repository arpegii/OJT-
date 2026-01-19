<!DOCTYPE html>
<html>
<head>
    <title>Login - Document Tracking System</title>
</head>
<body>
    <h2>Login</h2>

    @if(session('success'))
        <div style="color:green;">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div style="color:red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="{{ route('register') }}">Register</a></p>
</body>
</html>
