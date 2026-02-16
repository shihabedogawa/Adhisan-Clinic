<!DOCTYPE html>
<html>
<head>
    <title>Adhisan Clinic</title>
</head>
<body>
    <h1>Adhisan Clinic – Sistem Laboratorium</h1>

    @auth
        <a href="/dashboard">Dashboard</a>
    @else
        <a href="/login">Login</a>
    @endauth
</body>
</html>
