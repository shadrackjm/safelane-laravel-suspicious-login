<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Safelane - Log in</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #141E2A; color: #F1F0EA; display: grid; place-items: center; min-height: 100vh; margin: 0; }
        form { background: #1c2a3a; padding: 2rem; border-radius: 12px; width: 320px; }
        h1 { margin-top: 0; color: #34C89A; }
        input { width: 100%; padding: .6rem; margin: .3rem 0 1rem; border-radius: 6px; border: 1px solid #34506b; box-sizing: border-box; }
        button { width: 100%; padding: .7rem; background: #34C89A; border: 0; border-radius: 6px; font-weight: 700; cursor: pointer; }
        .error { color: #ff8b8b; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <form method="POST" action="/login">
        @csrf
        <h1>Safelane</h1>
        @error('email') <div class="error">{{ $message }}</div> @enderror
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Log in</button>
    </form>
</body>
</html>
