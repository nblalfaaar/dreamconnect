<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
redirectIfNotLoggedIn();

$database = new Database();
$db = $database->getConnection();

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Query SEMUA postingan (bukan hanya milik user) dengan pencarian dan pagination
$query = "SELECT p.*, u.username 
          FROM posts p 
          JOIN users u ON p.user_id = u.id 
          WHERE 1=1";
$countQuery = "SELECT COUNT(*) 
               FROM posts p 
               JOIN users u ON p.user_id = u.id 
               WHERE 1=1";

if (!empty($search)) {
    $query .= " AND (p.title LIKE :search OR p.content LIKE :search OR u.username LIKE :search)";
    $countQuery .= " AND (p.title LIKE :search OR p.content LIKE :search OR u.username LIKE :search)";
}

$query .= " ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset";

// Hitung total data
$stmt = $db->prepare($countQuery);
if (!empty($search)) {
    $searchTerm = "%$search%";
    $stmt->bindParam(':search', $searchTerm);
}
$stmt->execute();
$total = $stmt->fetchColumn();
$totalPages = ceil($total / $limit);

// Ambil data
$stmt = $db->prepare($query);
if (!empty($search)) {
    $searchTerm = "%$search%";
    $stmt->bindParam(':search', $searchTerm);
}
$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Semua Postingan</h2>
    </div>
    <div class="card-body">
        <!-- Search Form -->
        <form method="GET" class="search-box">
            <div class="form-group search-input">
                <input type="text" class="form-control" name="search" placeholder="Cari di semua postingan..." value="<?php echo $search; ?>">
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
            <?php if (!empty($search)): ?>
                <a href="all_posts.php" class="btn btn-warning">Reset</a>
            <?php endif; ?>
        </form>

    <!-- Posts Table -->
    <div class="table-responsive">
    <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?php echo $post['title']; ?></td>
                        <td>
                            <?php echo $post['username']; ?>
                            <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
                                <span style="background: var(--success); color: white; padding: 0.1rem 0.4rem; border-radius: 4px; font-size: 0.75rem; margin-left: 0.5rem;">Saya</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('d M Y H:i', strtotime($post['created_at'])); ?></td>
                        <td>
                            <a href="post_detail.php?id=<?php echo $post['id']; ?>" class="btn btn-primary btn-sm">Detail</a>
                            <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
                                <a href="post_form.php?id=<?php echo $post['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="post_delete.php?id=<?php echo $post['id']; ?>" class="btn btn-danger btn-sm btn-delete">Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
    </table>
    </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>" class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>