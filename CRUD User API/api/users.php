<?php
header("Content-Type: application/json");
require_once("../config/database.php");

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    // ✅ GET (READ) — ambil semua data user atau berdasarkan ID
    case 'GET':
        if (isset($_GET['id'])) {
            $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode($data ?: ["message" => "User tidak ditemukan"]);
        } else {
            $stmt = $conn->query("SELECT * FROM users");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    // ✅ POST (CREATE) — tambah user baru
    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        if (!isset($input['username'], $input['email'], $input['password'])) {
            echo json_encode(["success" => false, "message" => "Data tidak lengkap"]);
            exit;
        }
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $success = $stmt->execute([
            $input['username'],
            $input['email'],
            $input['password']
        ]);
        echo json_encode([
            "success" => $success,
            "message" => $success ? "User berhasil ditambahkan" : "Gagal menambah user"
        ]);
        break;

    // ✅ PUT (UPDATE) — ubah data user berdasarkan ID
    case 'PUT':
        if (!isset($_GET['id'])) {
            echo json_encode(["success" => false, "message" => "ID diperlukan"]);
            exit;
        }
        $input = json_decode(file_get_contents("php://input"), true);
        $stmt = $conn->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
        $success = $stmt->execute([
            $input['username'],
            $input['email'],
            $input['password'],
            $_GET['id']
        ]);
        echo json_encode([
            "success" => $success,
            "message" => $success ? "Data user berhasil diperbarui" : "Gagal memperbarui data user"
        ]);
        break;

    // ✅ DELETE (DELETE) — hapus user berdasarkan ID
    case 'DELETE':
        if (!isset($_GET['id'])) {
            echo json_encode(["success" => false, "message" => "ID diperlukan"]);
            exit;
        }
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $success = $stmt->execute([$_GET['id']]);
        echo json_encode([
            "success" => $success,
            "message" => $success ? "User berhasil dihapus" : "Gagal menghapus user"
        ]);
        break;

    // ❌ Jika method tidak sesuai
    default:
        echo json_encode(["message" => "Method tidak diizinkan"]);
        break;
}
?>
