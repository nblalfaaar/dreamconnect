<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
redirectIfNotLoggedIn();

$database = new Database();
$db = $database->getConnection();

$user_id = $_SESSION['user_id'];

// Hitung statistik user
$query = "SELECT COUNT(*) as total_posts FROM posts WHERE user_id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Ambil SEMUA postingan terbaru (bukan hanya milik user) dengan pagination (5 per halaman)
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

$countQuery = "SELECT COUNT(*) FROM posts";
$countStmt = $db->prepare($countQuery);
$countStmt->execute();
$totalPosts = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalPosts / $limit));

$query = "SELECT p.*, u.username 
          FROM posts p 
          JOIN users u ON p.user_id = u.id 
          ORDER BY p.created_at DESC 
          LIMIT :limit OFFSET :offset";
$stmt = $db->prepare($query);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-number"><?php echo $stats['total_posts']; ?></div>
        <div class="stat-label">Postingan Saya</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Semua Postingan Terbaru</h2>
    </div>
    <div class="card-body">
        <div class="post-grid">
            <?php foreach ($posts as $post): ?>
                <div class="post-card">
                    <?php if ($post['image']): ?>
                        <img src="../uploads/<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>" class="post-image">
                    <?php else: ?>
                        <div style="height: 200px; background: #f3f4f6; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-image" style="font-size: 3rem; color: #9ca3af;"></i>
                        </div>
                    <?php endif; ?>
                    <div class="post-content">
                        <h3 class="post-title"><?php echo $post['title']; ?></h3>
                        <p class="post-excerpt"><?php echo substr($post['content'], 0, 100) . '...'; ?></p>
                        <div class="post-meta">
                            <span>Oleh: <?php echo $post['username']; ?></span>
                            <span><?php echo date('d M Y', strtotime($post['created_at'])); ?></span>
                        </div>
                        <a href="post_detail.php?id=<?php echo $post['id']; ?>" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Baca Selengkapnya</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination for dashboard posts -->
        <?php if (isset($totalPages) && $totalPages > 1): ?>
            <div class="pagination" style="margin-top: 1.5rem;">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" class="page-link <?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="all_posts.php" class="btn btn-primary">Lihat Semua Postingan</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>