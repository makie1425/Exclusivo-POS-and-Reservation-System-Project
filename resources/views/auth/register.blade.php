<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <style>
        body { background:#0f172a; color:white; font-family:Arial; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
        .box { width:380px; padding:32px; background:#1e293b; border-radius:10px; box-shadow:0 20px 60px rgba(0,0,0,0.35); }
        h2 { text-align:center; margin-bottom:10px; }
        p.sub { text-align:center; color:#cbd5e1; margin:0 0 20px; font-size:14px; }
        label { display:block; margin-top:12px; font-size:13px; color:#cbd5e1; }
        input { width:100%; padding:12px; margin-top:6px; border:none; border-radius:6px; background:#0b1628; color:white; }
        button { width:100%; padding:12px; background:#22c55e; border:none; margin-top:18px; border-radius:6px; color:#0f172a; cursor:pointer; font-weight:bold; letter-spacing:0.2px; }
        button:hover { background:#16a34a; }
        .link { text-align:center; margin-top:12px; font-size:13px; }
        .link a { color:#93c5fd; text-decoration:none; }
        .link a:hover { text-decoration:underline; }
        .error { color:#f87171; margin-top:8px; font-size:13px; text-align:center; }
        .field-error { color:#f87171; font-size:12px; margin-top:4px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Create Account</h2>
    <p class="sub">Only customers can sign up here.</p>

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <label for="first_name">First Name</label>
        <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
        @error('first_name') <div class="field-error">{{ $message }}</div> @enderror

        <label for="last_name">Last Name</label>
        <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
        @error('last_name') <div class="field-error">{{ $message }}</div> @enderror

        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="{{ old('username') }}" required>
        @error('username') <div class="field-error">{{ $message }}</div> @enderror

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        @error('password') <div class="field-error">{{ $message }}</div> @enderror

        <label for="password_confirmation">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>

        <button type="submit">Create Account</button>
    </form>

    <div class="link">
        Already registered? <a href="{{ route('login') }}">Back to login</a>
    </div>
</div>

</body>
</html>
