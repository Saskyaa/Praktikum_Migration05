<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fafafa;
            margin: 20px;
        }
        h2 {
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        table th {
            background: #f0f0f0;
        }
        nav a {
            margin-right: 15px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }
        nav {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ route('pelanggan.index') }}">Pelanggan</a>
    <a href="{{ route('produk.index') }}">Produk</a>
    <a href="{{ route('pesanan.index') }}">Pesanan</a>
    <a href="{{ route('detail_pesanan.index') }}">Detail Pesanan</a>
</nav>

@yield('content')

</body>
</html>
