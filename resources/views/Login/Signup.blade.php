<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="{{ asset('css/Login_Signup/Login_Signup.css') }}" />
</head>

<body>
    <header>Sign Up</header>
    <main>
        <section class="Form">
            <form action="{{ url('/signup') }}" method="POST">
                @csrf
                <label for="usn">Username</label>
                <input type="text" id="usn" name="usn" placeholder="Username" value="{{ old('usn') }}" required>
                <label for="pw">Password</label>
                <input type="password" id="pw" name="pw" placeholder="Password" required>
                <label for="kpw">Konfirmasi Password</label>
                <input type="password" id="kpw" name="kpw" placeholder="Konfirmasi Password" required>
                @if ($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
                @endif
                <p>Sudah punya akun? <a href="login">Login</a></p>
                <button type="submit" name="signup">Sign Up</button>
            </form>
        </section>

    </main>

</body>

</html>