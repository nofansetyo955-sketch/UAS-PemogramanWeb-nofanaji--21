<?php
$judulAplikasi = "Sistem Manajemen Perpustakaan";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $judulAplikasi ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <span class="navbar-brand"><?= $judulAplikasi ?></span>
        </div>
    </nav>
 
    <main class="container my-4">
        <h2 class="h5">Daftar Buku</h2>
        <table class="table table-bordered bg-white">
            <thead>
                <tr><th>Kode</th><th>Judul</th><th>Penulis</th><th>Status</th></tr>
            </thead>
            <tbody>
                <tr><td colspan="4" class="text-center">Belum ada buku.</td></tr>
            </tbody>
        </table>
    </main>
</body>
</html>
