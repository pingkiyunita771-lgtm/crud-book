<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body style="background:#f5f5f5; font-family:sans-serif; text-align:center;">

    <h1 style="font-size:50px; color:green; margin-top:100px;">
        🎉 Login Berhasil
    </h1>

    <h2>
        Selamat datang, {{ session('user') }}
    </h2>

    <br>

    <form action="/logout" method="POST">
        @csrf
        <button style="padding:10px 20px; background:red; color:white;">
            Logout
        </button>
    </form>

</body>
</html>