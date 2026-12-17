<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$temaAktif = "terang";
if (isset($_GET["tema"]) && in_array($_GET["tema"], ["terang", "gelap"], true)) {
    $temaAktif = $_GET["tema"];
    setcookie("tema_tampilan", $temaAktif, time() + 60 * 60 * 24 * 30, "/");
    $_COOKIE["tema_tampilan"] = $temaAktif;
} elseif (isset($_COOKIE["tema_tampilan"]) && in_array($_COOKIE["tema_tampilan"], ["terang", "gelap"], true)) {
    $temaAktif = $_COOKIE["tema_tampilan"];
}

$temaBerikut = $temaAktif === "gelap" ? "terang" : "gelap";
$labelTemaBerikut = $temaBerikut === "gelap" ? "Mode Gelap" : "Mode Terang";

$queryTanpaTema = $_GET;
unset($queryTanpaTema["tema"]);
$queryTanpaTema["tema"] = $temaBerikut;
$urlTema = basename($_SERVER["PHP_SELF"] ?? "index.php") . "?" . http_build_query($queryTanpaTema);

$peranAktif = $_SESSION["peran"] ?? "user";

$bodyStyle = $temaAktif === "gelap"
    ? 'style="background-color:#0f172a;color:#e2e8f0;"'
    : 'style="background-color:#f4f6f9;color:#1e293b;"';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($judulHalaman) ? htmlspecialchars($judulHalaman) . " &middot; " : "" ?><?= defined("NAMA_APLIKASI") ? htmlspecialchars(NAMA_APLIKASI) : "Perpus Mini" ?></title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body class="<?= $temaAktif === "gelap" ? "tema-gelap" : "tema-terang" ?>" <?= $bodyStyle ?>>
<header class="navbar" <?= $temaAktif === "gelap" ? 'style="background-color:#1e293b;border-color:#334155;"' : '' ?>>
    <a class="brand" href="index.php"><?= defined("NAMA_APLIKASI") ? htmlspecialchars(NAMA_APLIKASI) : "Perpus Mini" ?></a>
    <nav class="menu">
        <a href="index.php" <?= $temaAktif === "gelap" ? 'style="color:#cbd5e1;"' : '' ?>>Katalog</a>
        <?php if ($peranAktif === "admin"): ?>
            <a href="tambah.php" <?= $temaAktif === "gelap" ? 'style="color:#cbd5e1;"' : '' ?>>Tambah Buku</a>
            <a href="aktivitas.php" <?= $temaAktif === "gelap" ? 'style="color:#cbd5e1;"' : '' ?>>Aktivitas</a>
        <?php endif; ?>
        <a class="btn-tema" href="<?= htmlspecialchars($urlTema) ?>" <?= $temaAktif === "gelap" ? 'style="color:#f8fafc;border-color:#475569;"' : '' ?>><?= htmlspecialchars($labelTemaBerikut) ?></a>
        <span class="akun">
            <?= htmlspecialchars($_SESSION["nama"] ?? "Boby") ?>
            <span class="lencana"><?= htmlspecialchars(strtoupper($peranAktif)) ?></span>
            <a href="logout.php" <?= $temaAktif === "gelap" ? 'style="color:#cbd5e1;"' : '' ?>>Keluar</a>
            <a class="tautan-semua-sesi" href="logout.php?semua=1">Keluar semua sesi</a>
        </span>
    </nav>
</header>
<?php if ($temaAktif === "gelap"): ?>
<style>
.konten, .sidebar { background-color: #1e293b !important; border-color: #334155 !important; color: #e2e8f0 !important; }
.ringkas, .tabel-data caption, .ringkasan li, .form-cari label, .form-vertikal label, .footer { color: #94a3b8 !important; }
.tabel-data th, .tabel-data td { border-color: #334155 !important; }
.tabel-data thead th { background-color: #0f172a !important; color: #cbd5e1 !important; }
.daftar-kategori li a { color: #cbd5e1 !important; }
.daftar-kategori li a:hover { background-color: #334155 !important; }
.daftar-kategori li a.aktif { background-color: #312e81 !important; color: #e0e7ff !important; }
.ringkasan li strong { color: #f8fafc !important; }
.form-cari input, .form-vertikal input, .form-vertikal select { background-color: #0f172a !important; color: #f8fafc !important; border-color: #475569 !important; }
</style>
<?php endif; ?>
