<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/Login_Signup/Login_Signup.css') }}" />
</head>

<body>
    <header>Login</header>
    <main>
        <section class="Form">
            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <label for="usn">Username</label>
                <input type="text" id="usn" name="usn" placeholder="Username" value="{{ old('usn') }}" required>
                <label for="pw">Password</label>
                <input type="password" id="pw" name="pw" placeholder="Password" required>
                <label class="add" for="add">
                    <input type="checkbox" id="add" name="add" value="1"> Ingat saya selama 30 hari
                </label>

                @if (session('pesan_sukses'))
                    <div class="alert-success">
                        {{ session('pesan_sukses') }}
                    </div>
                @endif

                @if (session('pesan_salah'))
                    <div class="alert-error">
                        {{ session('pesan_salah') }}
                    </div>
                @endif

                <p>Belum punya akun? <a href="signup">Buat Akun</a></p>
                <button type="submit">Login</button>
            </form>
        </section>
    </main>
</body>

</html>