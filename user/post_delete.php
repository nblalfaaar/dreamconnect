<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
redirectIfNotLoggedIn();

if (!isset($_GET['id'])) {
    header("Location: posts.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Cek kepemilikan postingan
$query = "SELECT * FROM posts WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $_GET['id']);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    header("Location: posts.php");
    exit();
}

$post = $stmt->fetch(PDO::FETCH_ASSOC);

// Hanya pemilik postingan atau admin yang bisa menghapus
if ($post['user_id'] != $_SESSION['user_id'] && !isAdmin()) {
    header("Location: posts.php");
    exit();
}

// Hapus postingan
$query = "DELETE FROM posts WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $_GET['id']);

if ($stmt->execute()) {
    // Hapus file gambar jika ada
    if ($post['image'] && file_exists('../uploads/' . $post['image'])) {
        unlink('../uploads/' . $post['image']);
    }
    $_SESSION['success'] = 'Postingan berhasil dihapus!';
} else {
    $_SESSION['error'] = 'Gagal menghapus postingan!';
}

$redirect = isAdmin() ? '../admin/posts.php' : 'posts.php';
header("Location: $redirect");
exit();
?>