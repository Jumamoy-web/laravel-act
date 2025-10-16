<!DOCTYPE html>
<html>
<head>
    <title>Inventory System</title>
    <style>

        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9f9f9;
            color: #333;
        }

        nav {
            background-color: #004d99;
            padding: 15px 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        nav a:hover {
            color: #ffcc00;
        }

        hr {
            border: 0;
            height: 1px;
            background: #ddd;
            margin: 0;
        }

        body {
            padding: 30px;
        }


        .content {
            background: white;
            padding: 25px;
            margin-top: 20px;
            border-radius: 6px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>
    <nav>
        <a href="/products">Products</a>
        <a href="/suppliers">Suppliers</a>
        <a href="/stock-logs">Stock Logs</a>
    </nav>
    <hr>
    <div class="content">
        @yield('content')
    </div>
</body>
</html>
