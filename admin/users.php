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
$query = "SELECT * FROM users WHERE 1=1";
$countQuery = "SELECT COUNT(*) FROM users WHERE 1=1";

if (!empty($search)) {
    $query .= " AND (username LIKE :search OR email LIKE :search)";
    $countQuery .= " AND (username LIKE :search OR email LIKE :search)";
}

$query .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";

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
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Kelola User</h2>
    </div>
    <div class="card-body">
        <?php displaySessionMessage(); ?>
        <!-- Search Form -->
        <form method="GET" class="search-box">
            <div class="form-group search-input">
                <input type="text" class="form-control" name="search" placeholder="Cari user..." value="<?php echo $search; ?>">
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
            <?php if (!empty($search)): ?>
                <a href="users.php" class="btn btn-warning">Reset</a>
            <?php endif; ?>
        </form>

    <!-- Users Table -->
    <div class="table-responsive">
    <table class="table">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['username']; ?></td>
                        <td><?php echo $user['email']; ?></td>
                        <td>
                            <span style="padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.875rem; font-weight: 500; background: <?php echo $user['role'] == 'admin' ? '#fef3c7' : '#d1fae5'; ?>; color: <?php echo $user['role'] == 'admin' ? '#92400e' : '#065f46'; ?>;">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <a href="user_detail.php?id=<?php echo $user['id']; ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-info-circle" aria-hidden="true"></i> Detail</a>
                            <a href="user_edit.php?id=<?php echo $user['id']; ?>" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Edit</a>
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <a href="user_delete.php?id=<?php echo $user['id']; ?>" class="btn btn-danger btn-sm btn-delete"><i class="fa-solid fa-trash" aria-hidden="true"></i> Hapus</a>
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