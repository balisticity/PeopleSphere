<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login – {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/peoplesphere.css') }}">
</head>
<body class="login-body">
    <div class="login-box">
        <h1>PeopleSphere</h1>
        <p class="sub">Human Resource Management System</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
                @error('password') <p class="error">{{ $message }}</p> @enderror
            </div>

            <label class="remember"><input type="checkbox" name="remember" value="1"> Remember me</label>

            <button type="submit" class="btn">Log in</button>
        </form>

        <p class="muted" style="text-align:center;font-size:13px;margin-top:18px">
            Accounts are created by the administrator.
        </p>
    </div>
</body>
</html>