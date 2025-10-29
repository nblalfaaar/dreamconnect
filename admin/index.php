<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
redirectIfNotAdmin();

$database = new Database();
$db = $database->getConnection();

// Hitung statistik
$queries = [
    'total_users' => "SELECT COUNT(*) FROM users",
    'total_posts' => "SELECT COUNT(*) FROM posts",
    'total_admins' => "SELECT COUNT(*) FROM users WHERE role = 'admin'"
];

$stats = [];
foreach ($queries as $key => $query) {
    $stmt = $db->query($query);
    $stats[$key] = $stmt->fetchColumn();
}

// Ambil postingan terbaru dengan pagination (5 per halaman)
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
        <div class="stat-number"><?php echo $stats['total_users']; ?></div>
        <div class="stat-label">Total User</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?php echo $stats['total_posts']; ?></div>
        <div class="stat-label">Total Postingan</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?php echo $stats['total_admins']; ?></div>
        <div class="stat-label">Admin</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Postingan Terbaru</h2>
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
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

            <!-- Pagination for admin posts -->
            <?php if (isset($totalPages) && $totalPages > 1): ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>" class="page-link <?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

<div class="split-grid">
    <div class="card">
        <div class="card-header">
            <h3>Tindakan Cepat</h3>
        </div>
        <div class="card-body">
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <a href="users.php" class="btn btn-primary">Kelola User</a>
                <a href="posts.php" class="btn btn-primary">Kelola Postingan</a>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3>Info Sistem</h3>
        </div>
        <div class="card-body">
            <p><strong>Versi PHP:</strong> <?php echo phpversion(); ?></p>
            <p><strong>Database:</strong> MySQL</p>
            <p><strong>Waktu Server:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>