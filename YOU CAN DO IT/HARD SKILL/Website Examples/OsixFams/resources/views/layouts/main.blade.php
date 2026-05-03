<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Osix_Fams</title>
    <link rel="stylesheet" href="/css/anggota.css">
    <link rel="stylesheet" href="/css/album.css">
    <link rel="stylesheet" href="/css/kegiatan.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="/js/anggota.js" defer></script>
    <style>
        .icon-bar {
            position: absolute;
            margin: 20px;
            background: #7B7B7B;
            color: #fff;
            right: 35px;
            top: 40px;
            padding: 50px 100px;
        }
    </style>
</head>
<body>

    <header class="navbar">
        <a href="/"><h1>OsixFams</h1></a>
        <a href="#" class="icon"><i class='bx bx-menu'></i></a>
    </header>

    <div class="icon-bar">
        <ul>
            <li>Dashboard</li>
            <li>Login</li>
        </ul>
    </div>

    <nav class="sub-navbar">
            <a href="/anggota"><h3>Anggota</h3></a>
            <a href="/album"><h3>Album</h3></a>
            <a href="/kegiatan"><h3>Kegiatan</h3></a>
        </ul>
    </nav>

    @yield('content')

    <footer class="footer">
        <h1>Footer</h1>
    </footer>

</body>
</html>