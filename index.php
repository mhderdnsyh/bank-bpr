<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Website Bank BPR</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        nav { background: #003366; padding: 15px; }
        nav a { color: white; text-decoration: none; margin-right: 15px; font-weight: bold; }
        .container { padding: 20px; }
    </style>
</head>
<body>

<nav>
    <a href="index.php?page=beranda">Beranda</a>
    <a href="index.php?page=produk">Produk</a>
    <a href="index.php?page=laporan">Laporan</a>
    <a href="index.php?page=berita">Informasi Berita</a>
    <a href="index.php?page=lokasi">Lokasi</a>
</nav>

<div class="container">
    <?php
    $page = isset($_GET['page']) ? $_GET['page'] : 'beranda';
    
    if (file_exists($page . '.php')) {
        include $page . '.php';
    } else {
        echo "<h2>Halaman tidak ditemukan.</h2>";
    }
    ?>
</div>

</body>
</html>