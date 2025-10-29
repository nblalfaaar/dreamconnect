<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
redirectIfNotAdmin();

$database = new Database();
$db = $database->getConnection();

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Query dengan pencarian dan pagination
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

// Ambil data - FIX: bind parameter search sebelum limit & offset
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
        <h2>Kelola Semua Postingan</h2>
    </div>
    <div class="card-body">
        <?php displaySessionMessage(); ?>
        <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1rem;">
            <a href="../user/post_form.php" class="btn btn-success"><i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Postingan</a>
        </div>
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
                    <th>Penulis</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?php echo $post['title']; ?></td>
                        <td><?php echo $post['username']; ?></td>
                        <td><?php echo date('d M Y H:i', strtotime($post['created_at'])); ?></td>
                        <td>
                            <a href="../user/post_detail.php?id=<?php echo $post['id']; ?>" class="btn btn-primary btn-sm">Detail</a>
                            <a href="../user/post_form.php?id=<?php echo $post['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="../user/post_delete.php?id=<?php echo $post['id']; ?>" class="btn btn-danger btn-sm btn-delete">Hapus</a>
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