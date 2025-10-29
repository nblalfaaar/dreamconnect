<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
redirectIfNotLoggedIn();

$database = new Database();
$db = $database->getConnection();

$user_id = $_SESSION['user_id'];
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Query dengan pencarian dan pagination
$query = "SELECT * FROM posts WHERE user_id = :user_id";
$countQuery = "SELECT COUNT(*) FROM posts WHERE user_id = :user_id";

if (!empty($search)) {
    $query .= " AND (title LIKE :search OR content LIKE :search)";
    $countQuery .= " AND (title LIKE :search OR content LIKE :search)";
}

$query .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";

// Hitung total data
$stmt = $db->prepare($countQuery);
$stmt->bindParam(':user_id', $user_id);
if (!empty($search)) {
    $searchTerm = "%$search%";
    $stmt->bindParam(':search', $searchTerm);
}
$stmt->execute();
$total = $stmt->fetchColumn();
$totalPages = ceil($total / $limit);

// Ambil data
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
if (!empty($search)) {
    $searchTerm = "%$search%";
    $stmt->bindParam(':search', $searchTerm);
}
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Kelola Postingan Saya</h2>
        <a href="post_form.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Postingan
        </a>
    </div>
    <div class="card-body">
        <?php displaySessionMessage(); ?>
        <!-- Search Form -->
        <form method="GET" class="search-box">
            <div class="form-group search-input">
                <input type="text" class="form-control" name="search" placeholder="Cari postingan..." value="<?php echo $search; ?>">
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
            <?php if (!empty($search)): ?>
                <a href="posts.php" class="btn btn-warning">Reset</a>
            <?php endif; ?>
        </form>

    <!-- Posts Table -->
    <div class="table-responsive">
    <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?php echo $post['title']; ?></td>
                        <td><?php echo date('d M Y H:i', strtotime($post['created_at'])); ?></td>
                        <td>
                            <a href="post_detail.php?id=<?php echo $post['id']; ?>" class="btn btn-primary btn-sm">Detail</a>
                            <a href="post_form.php?id=<?php echo $post['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="post_delete.php?id=<?php echo $post['id']; ?>" class="btn btn-danger btn-sm btn-delete">Hapus</a>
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