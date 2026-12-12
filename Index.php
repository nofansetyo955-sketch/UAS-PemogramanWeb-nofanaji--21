<?php
require "Buku.php";
session_start(); // menyimpan data selama browser terbuka
 
if (!isset($_SESSION["buku"])) {
    $_SESSION["buku"] = [
        new Buku("B01", "Dasar PHP", "Andi"),
        new Buku("B02", "Belajar OOP", "Sari"),
    ];
}
 
$pesan = "";
if (isset($_POST["ubah"])) {
    foreach ($_SESSION["buku"] as $b) {
        if ($b->getKode() == $_POST["ubah"]) {
            $b->ubahStatus();
            $pesan = "Status buku diperbarui.";
        }
    }
} elseif (isset($_POST["kode"])) {
    $kode    = trim($_POST["kode"]);
    $judul   = trim($_POST["judul"]);
    $penulis = trim($_POST["penulis"]);
 
    $kodeSama = false;
    foreach ($_SESSION["buku"] as $b) {
        if ($b->getKode() == $kode) {
            $kodeSama = true;
        }
    }
 
    // Validasi
    if ($kode == "" || $judul == "" || $penulis == "") {
        $pesan = "Semua kolom wajib diisi.";
    } elseif (strlen($kode) != 3) {
        $pesan = "Kode harus 3 karakter, contoh B03.";
    } elseif ($kodeSama) {
        $pesan = "Kode sudah dipakai.";
    } else {
        $_SESSION["buku"][] = new Buku($kode, $judul, $penulis);
        $pesan = "Buku berhasil ditambahkan.";
    }
}
 
// switch-case: menentukan kategori dari huruf pertama kode
function kategori($kode)
{
    switch (strtoupper(substr($kode, 0, 1))) {
        case "B": return "Komputer";
        case "N": return "Novel";
        default:  return "Umum";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Manajemen Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-success">
        <div class="container"><span class="navbar-brand">Sistem Manajemen Perpustakaan</span></div>
    </nav>
 
    <main class="container my-4">
        <?php if ($pesan != ""): ?>
            <div class="alert alert-info"><?= $pesan ?></div>
        <?php endif; ?>
 
        <form method="post" class="mb-4">
            <input name="kode" class="form-control mb-2" placeholder="Kode (B03)">
            <input name="judul" class="form-control mb-2" placeholder="Judul">
            <input name="penulis" class="form-control mb-2" placeholder="Penulis">
            <button class="btn btn-success">Tambah buku</button>
        </form>
 
        <table class="table table-bordered bg-white">
            <tr><th>Kode</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr>
            <?php foreach ($_SESSION["buku"] as $buku): ?>
            <tr>
                <td><?= htmlspecialchars($buku->getKode()) ?></td>
                <td><?= htmlspecialchars($buku->getJudul()) ?></td>
                <td><?= htmlspecialchars($buku->getPenulis()) ?></td>
                <td><?= kategori($buku->getKode()) ?></td>
                <td><?= $buku->getStatus() ?></td>
                <td>
                    <form method="post">
                        <button name="ubah" value="<?= htmlspecialchars($buku->getKode()) ?>" class="btn btn-sm btn-warning">
                            <?= $buku->getStatus() == "Tersedia" ? "Pinjam" : "Kembalikan" ?>
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </main>
</body>
</html>
