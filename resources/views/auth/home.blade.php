<!DOCTYPE html>
<html>
<head>
    <title>Document Tracking System</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container container-lg">
        <h1>Document Tracking System</h1>
        <p class="subtitle">
            Securely track, manage, and monitor documents in one place
        </p>

        <div class="actions">
            <a href="{{ route('login') }}" class="btn">Login</a>
            <a href="{{ route('register') }}" class="btn btn-outline">Register</a>
        </div>
    </div>
</body>
</html>
