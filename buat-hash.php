<?php
$hashAdmin = password_hash("admin123", PASSWORD_DEFAULT);
$hashPetugas = password_hash("petugas123", PASSWORD_DEFAULT);

header("Content-Type: text/plain; charset=utf-8");
echo "INSERT INTO pengguna (username, nama, sandi, peran) VALUES\n";
echo "('admin', 'Boby', '" . $hashAdmin . "', 'admin'),\n";
echo "('petugas', 'Boby', '" . $hashPetugas . "', 'user');\n";
