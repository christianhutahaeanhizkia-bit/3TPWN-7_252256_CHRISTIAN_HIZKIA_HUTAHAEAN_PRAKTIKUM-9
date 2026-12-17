<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

if (isset($koneksi) && $koneksi instanceof mysqli) {
    $idSesi = (int) $_SESSION["id"];
    $stmtLogout = mysqli_prepare($koneksi, "SELECT terakhir_logout FROM pengguna WHERE id = ? LIMIT 1");
    if ($stmtLogout) {
        mysqli_stmt_bind_param($stmtLogout, "i", $idSesi);
        mysqli_stmt_execute($stmtLogout);
        $resLogout = mysqli_stmt_get_result($stmtLogout);
        $rowLogout = $resLogout ? mysqli_fetch_assoc($resLogout) : null;
        mysqli_stmt_close($stmtLogout);

        if ($rowLogout && !empty($rowLogout["terakhir_logout"])) {
            $waktuLogout = strtotime((string) $rowLogout["terakhir_logout"]);
            $waktuLogin  = (int) ($_SESSION["waktu_login"] ?? 0);
            if ($waktuLogout !== false && $waktuLogin <= $waktuLogout) {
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
                header("Location: login.php?status=sesi-berakhir");
                exit;
            }
        }
    }
}

function butuhPeran(string $peran): void
{
    if (($_SESSION["peran"] ?? "") !== $peran) {
        http_response_code(403);
        exit("Halaman ini hanya untuk " . htmlspecialchars($peran) . ".");
    }
}
