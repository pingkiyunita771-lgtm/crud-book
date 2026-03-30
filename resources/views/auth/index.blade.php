<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body style="font-family:sans-serif; background:#f5f5f5;">

<div style="width:300px; margin:100px auto; background:white; padding:20px; border-radius:10px;">
    
    <h2 style="text-align:center;">Login</h2>

    @if(session('error'))
        <p style="color:red; text-align:center;">
            {{ session('error') }}
        </p>
    @endif

    <form method="POST" action="/login">
        @csrf

        <input type="email" name="email" placeholder="Email" required 
            style="width:100%; padding:10px; margin-bottom:10px;">

        <input type="password" name="password" placeholder="Password" required 
            style="width:100%; padding:10px; margin-bottom:10px;">

        <button type="submit" 
            style="width:100%; padding:10px; background:green; color:white;">
            Login
        </button>
    </form>

</div>

</body>
</html>