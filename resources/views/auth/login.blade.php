<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { background:#0f172a; color:white; font-family:Arial; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
        .box { width:360px; padding:30px; background:#1e293b; border-radius:10px; box-shadow:0 20px 60px rgba(0,0,0,0.35); }
        h2 { text-align:center; margin-bottom:10px; }
        p.sub { text-align:center; color:#cbd5e1; margin:0 0 20px; font-size:14px; }
        label { display:block; margin-top:12px; font-size:13px; color:#cbd5e1; }
        input { width:100%; padding:12px; margin-top:6px; border:none; border-radius:6px; background:#0b1628; color:white; }
        button { width:100%; padding:12px; background:#2563eb; border:none; margin-top:18px; border-radius:6px; color:white; cursor:pointer; font-weight:bold; letter-spacing:0.2px; }
        button:hover { background:#1d4ed8; }
        .link { text-align:center; margin-top:12px; font-size:13px; }
        .link a { color:#93c5fd; text-decoration:none; }
        .link a:hover { text-decoration:underline; }
        .error { color:#f87171; margin-top:8px; font-size:13px; text-align:center; }
    </style>
</head>
<body>

<div class="box">
    <h2>Sign In</h2>
    <p class="sub">Admins use email, customers use username.</p>

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <label for="identifier">Email or Username</label>
        <input type="text" id="identifier" name="identifier" placeholder="admin@example.com or customer123" value="{{ old('identifier') }}" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>
    </form>

    <div class="link">
        Don't have an account? <a href="{{ route('register') }}">Create one</a>
    </div>
</div>

</body>
</html>
