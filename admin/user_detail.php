<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
redirectIfNotAdmin();

$database = new Database();
$db = $database->getConnection();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: users.php');
    exit();
}

$userId = (int) $_GET['id'];

// Fetch user
$query = "SELECT id, username, email, role, created_at FROM users WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $userId, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: users.php');
    exit();
}

// Count posts by user
$countQuery = "SELECT COUNT(*) FROM posts WHERE user_id = :user_id";
$countStmt = $db->prepare($countQuery);
$countStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
$countStmt->execute();
$totalPosts = (int) $countStmt->fetchColumn();

// Recent posts by user
$postsQuery = "SELECT id, title, created_at FROM posts WHERE user_id = :user_id ORDER BY created_at DESC LIMIT 10";
$postsStmt = $db->prepare($postsQuery);
$postsStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
$postsStmt->execute();
$recentPosts = $postsStmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php include '../includes/header.php'; ?>

<div class="card" style="max-width: 900px; margin: 2rem auto;">
    <div class="card-header">
        <h2>Detail User - <?php echo htmlspecialchars($user['username']); ?></h2>
    </div>
    <div class="card-body">
        <div class="user-profile" style="display:flex; gap:2rem; align-items:flex-start;">
            <div style="flex: 0 0 200px; text-align:center;">
                <div style="width:140px; height:140px; border-radius:50%; background:linear-gradient(135deg,#f3e7e9,#fdeff3); display:inline-flex; align-items:center; justify-content:center; font-size:3rem; color:#8b5f71;">
                    <?php echo strtoupper(substr($user['username'],0,1)); ?>
                </div>
                <p style="margin-top:0.75rem; color:var(--text-light);">Member sejak<br><?php echo date('d M Y', strtotime($user['created_at'])); ?></p>
            </div>

            <div style="flex:1;">
                <h3 style="margin-top:0;">Profil</h3>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Role:</strong> <?php echo htmlspecialchars(ucfirst($user['role'])); ?></p>

                <h3>Statistik</h3>
                <p><strong>Total Postingan:</strong> <?php echo $totalPosts; ?></p>

                <h3>Postingan Terbaru</h3>
                <?php if (empty($recentPosts)): ?>
                    <p>Tidak ada postingan.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($recentPosts as $p): ?>
                            <li><a href="../user/post_detail.php?id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['title']); ?></a> — <?php echo date('d M Y', strtotime($p['created_at'])); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <div style="margin-top:1.5rem; display:flex; gap:1rem;">
            <a href="user_edit.php?id=<?php echo $user['id']; ?>" class="btn btn-warning">Edit User</a>
            <a href="users.php" class="btn btn-outline">Kembali</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
