<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Arsip Dokumen Prodi</title>
</head>
<body>

    <h2>Arsip Dokumen Program Studi</h2>
    <h3>Login Pengguna</h3>

    @if ($errors->any())
        <p style="color: red;">
            {{ $errors->first() }}
        </p>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf

        <div>
            <label>Email</label>
            <input type="email" name="email"
                value="{{ old('email') }}" required>
        </div>

        <br>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <br>

        <button type="submit">Login</button>
    </form>

</body>
</html>
