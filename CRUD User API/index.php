<?php
header("Content-Type: application/json");

echo json_encode([
    "message" => "Selamat datang di CRUD API (Users)",
    "author" => "Asrianti Rombe Tandiayu",
    "endpoints" => [
        "GET /api/users" => "Tampilkan semua user",
        "GET /api/users?id=1" => "Tampilkan user berdasarkan ID",
        "POST /api/users" => "Tambah user baru (JSON body)",
        "PUT /api/users?id=1" => "Perbarui data user berdasarkan ID",
        "DELETE /api/users?id=1" => "Hapus user berdasarkan ID"
    ]
], JSON_PRETTY_PRINT);
?>
