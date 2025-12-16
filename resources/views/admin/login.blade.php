<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        body { background:#0f172a; color:white; font-family:Arial; display:flex; justify-content:center; align-items:center; height:100vh; }
        .box { width:350px; padding:30px; background:#1e293b; border-radius:10px; }
        input { width:100%; padding:10px; margin-top:10px; border:none; border-radius:5px; }
        button { width:100%; padding:10px; background:#2563eb; border:none; margin-top:15px; border-radius:5px; color:white; cursor:pointer; }
        button:hover { background:#1d4ed8; }
    </style>
</head>
<body>

<div class="box">
    <h2 style="text-align:center;">Admin Login</h2>

    @if($errors->any())
        <p style="color:#f87171; text-align:center;">
            {{ $errors->first() }}
        </p>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}">
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>

