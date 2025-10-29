<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
redirectIfNotAdmin();

if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit();
}

$user_id = $_GET['id'];
$database = new Database();
$db = $database->getConnection();

// Cek apakah user yang akan dihapus ada
$query = "SELECT * FROM users WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $user_id);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    $_SESSION['error'] = 'User tidak ditemukan!';
    header("Location: users.php");
    exit();
}

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Cek apakah user yang dihapus adalah admin sendiri
if ($user_id == $_SESSION['user_id']) {
    $_SESSION['error'] = 'Tidak dapat menghapus akun sendiri!';
    header("Location: users.php");
    exit();
}

// Mulai transaction untuk memastikan konsistensi data
try {
    $db->beginTransaction();

    // 1. Hapus semua postingan user beserta gambar-gambarnya
    $query = "SELECT image FROM posts WHERE user_id = :user_id AND image IS NOT NULL";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Hapus file gambar postingan
    foreach ($posts as $post) {
        if ($post['image'] && file_exists('../uploads/' . $post['image'])) {
            unlink('../uploads/' . $post['image']);
        }
    }

    // 2. Hapus semua postingan user
    $query = "DELETE FROM posts WHERE user_id = :user_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();

    // 3. Hapus user
    $query = "DELETE FROM users WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();

    // Commit transaction
    $db->commit();

    $_SESSION['success'] = 'User ' . $user['username'] . ' berhasil dihapus beserta semua postingannya!';

} catch (Exception $e) {
    // Rollback transaction jika ada error
    $db->rollBack();
    $_SESSION['error'] = 'Terjadi kesalahan saat menghapus user: ' . $e->getMessage();
}

header("Location: users.php");
exit();
?>