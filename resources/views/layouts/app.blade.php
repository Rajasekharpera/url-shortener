<!DOCTYPE html>
<html>
<head>
    <title>URL Shortener</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; }
        .container { width: 90%; margin: 20px auto; background: #fff; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #eee; }
        .btn { padding: 6px 10px; background: #3490dc; color: #fff; border: none; cursor: pointer; }
        .logout { float: right; }
    </style>
</head>
<body>

<div class="container">
    <div>
        <strong>Dashboard</strong>
        <form method="POST" action="/logout" class="logout">
            @csrf
            <button class="btn">Logout</button>
        </form>
    </div>

    <hr>

    @yield('content')
</div>

</body>
</html>