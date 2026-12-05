<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Portal')</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 200px;
            flex-shrink: 0;
            background-color: black;
            color: whitesmoke;
            padding: 20px;
            box-sizing: border-box;
        }
        .sidebar h2 {
            font-size: 1.2rem;
            margin-top: 0;
        }
        .sidebar a {
            display: block;
            color: whitesmoke;
            text-decoration: none;
            padding: 12px;
            margin-bottom: 8px;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background-color: gray;
        }
        .content {
            flex: 1;
            padding: 30px;
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <h2>Students Portal</h2>
        <a href="/">Home</a>
        <a href="/students">Students</a>
        <a href="/about">About Us</a>
    </aside>
    <main class="content">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
