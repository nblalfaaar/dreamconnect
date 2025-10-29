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

$query = "SELECT p.*, u.username 
          FROM posts p 
          JOIN users u ON p.user_id = u.id 
          WHERE p.id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $_GET['id']);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    header("Location: posts.php");
    exit();
}

$post = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="card" style="max-width: 800px; margin: 2rem auto;">
    <div class="card-body">
        <?php if ($post['image']): ?>
            <img src="../uploads/<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>" style="width: 100%; height: 300px; object-fit: cover; border-radius: 8px; margin-bottom: 1.5rem;">
        <?php endif; ?>
        
        <h1 style="margin-bottom: 1rem; color: var(--dark);"><?php echo $post['title']; ?></h1>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid var(--gray-light);">
            <div>
                <strong>Oleh:</strong> <?php echo $post['username']; ?>
            </div>
            <div style="color: var(--gray);">
                <strong>Dibuat:</strong> <?php echo date('d M Y H:i', strtotime($post['created_at'])); ?>
            </div>
        </div>
        
        <div style="line-height: 1.8; font-size: 1.1rem;">
            <?php echo nl2br($post['content']); ?>
        </div>
        
        <div style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid var(--gray-light);">
            <?php if ($post['user_id'] == $_SESSION['user_id'] || isAdmin()): ?>
                <a href="post_form.php?id=<?php echo $post['id']; ?>" class="btn btn-warning">Edit</a>
                <a href="post_delete.php?id=<?php echo $post['id']; ?>" class="btn btn-danger btn-delete">Hapus</a>
            <?php endif; ?>
            <!-- Tombol navigasi baru -->
            <?php if (isAdmin()): ?>
                <a href="../admin/posts.php" class="btn btn-primary">Kembali ke Kelola Postingan</a>
            <?php else: ?>
                <a href="all_posts.php" class="btn btn-primary">Kembali ke Semua Postingan</a>
                <a href="posts.php" class="btn btn-warning">Ke Postingan Saya</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>