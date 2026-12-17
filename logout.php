<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require __DIR__ . "/koneksi.php";

$keluarSemua = (($_GET["semua"] ?? $_POST["semua"] ?? "") === "1");

if ($keluarSemua && !empty($_SESSION["id"])) {
    $idPengguna = (int) $_SESSION["id"];
    $stmt = mysqli_prepare($koneksi, "UPDATE pengguna SET terakhir_logout = NOW() WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $idPengguna);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}
session_destroy();

$tujuan = $keluarSemua ? "login.php?status=sesi-berakhir" : "login.php";
header("Location: " . $tujuan);
exit;
