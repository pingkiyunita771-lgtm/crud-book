<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body style="background:#f5f5f5; font-family:sans-serif;">

    <h1 style="font-size:50px; text-align:center; color:green;">
        Login Berhasil 🎉
    </h1>

    <h2 style="text-align:center;">
        Selamat datang, {{ session('user') }}
    </h2>

    <div style="text-align:center; margin-top:20px;">
        <a href="/logout" 
           style="padding:10px 20px; background:red; color:white; text-decoration:none;">
           Logout
        </a>
    </div>

</body>
</html>