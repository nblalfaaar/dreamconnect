<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$database = new Database();
$db = $database->getConnection();


$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

// Count total posts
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

<?php include 'includes/header.php'; ?>
<?php if (isLoggedIn() && !isAdmin()): ?>
    <div style="text-align: center; margin-bottom: 2rem;">
        <a href="<?php echo BASE_URL; ?>/user/all_posts.php" class="btn btn-primary">Jelajahi Semua Postingan</a>
        <a href="<?php echo BASE_URL; ?>/user/posts.php" class="btn btn-warning">Kelola Postingan Saya</a>
    </div>
<?php endif; ?>

<!-- Hero section -->
<section class="hero">
    <div class="hero-inner">
        <h1 class="hero-title">DreamConnect</h1>
        <p class="hero-subtitle">Tempat berbagi mimpi dan inspirasi</p>
        <div class="hero-cta">
            <?php if (!isLoggedIn()): ?>
                <a href="<?php echo BASE_URL; ?>/auth/register.php" class="btn btn-primary btn-lg">Mulai Sekarang</a>
                <a href="<?php echo BASE_URL; ?>/auth/login.php" class="btn btn-outline">Masuk</a>
            <?php else: ?>
                <a href="<?php echo isAdmin() ? (BASE_URL . '/admin/index.php') : (BASE_URL . '/user/index.php'); ?>" class="btn btn-primary btn-lg">Masuk Dashboard</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="hero-media">
        <img src="<?php echo asset('assets/images/nctdream.png'); ?>" alt="NCT Dream" class="hero-image">
    </div>
    <div class="hero-wave" aria-hidden="true"></div>
</section>

<!-- Features / About -->
<section class="features">
    <div class="feature-grid">
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-bullhorn"></i></div>
            <h3>Bagikan Ide</h3>
            <p>Publikasikan mimpi dan ide Anda untuk menginspirasi orang lain.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-users"></i></div>
            <h3>Komunitas</h3>
            <p>Temukan orang dengan minat serupa, berdiskusi, dan kolaborasi.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-lightbulb"></i></div>
            <h3>Inspirasional</h3>
            <p>Dapatkan inspirasi dari cerita dan pengalaman nyata.</p>
        </div>
    </div>
</section>

<div class="card">
    <div class="card-header">
        <h2>Postingan Terbaru</h2>
    </div>
    <div class="card-body">
        <?php if (empty($posts)): ?>
            <div style="text-align: center; padding: 2rem; color: var(--gray);">
                <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <p>Belum ada postingan. Jadilah yang pertama berbagi!</p>
            </div>
        <?php else: ?>
            <div class="post-grid">
                <?php foreach ($posts as $post): ?>
                    <div class="post-card">
                        <?php if ($post['image']): ?>
                            <img src="<?php echo BASE_URL; ?>/uploads/<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>" class="post-image">
                        <?php else: ?>
                            <div style="height: 200px; background: #f3f4f6; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-image" style="font-size: 3rem; color: #9ca3af;"></i>
                            </div>
                        <?php endif; ?>
                                        <div class="post-content">
                                            <h3 class="post-title"><?php echo $post['title']; ?></h3>
                                            <p class="post-excerpt"><?php echo substr($post['content'], 0, 100) . '...'; ?></p>
                                            <div class="post-meta">
                                                <span><i class="fa-solid fa-user" aria-hidden="true"></i> Oleh: <?php echo $post['username']; ?></span>
                                                <span><i class="fa-solid fa-calendar-days" aria-hidden="true"></i> <?php echo date('d M Y', strtotime($post['created_at'])); ?></span>
                                            </div>
                                            <a href="<?php echo BASE_URL; ?>/user/post_detail.php?id=<?php echo $post['id']; ?>" class="btn btn-primary" style="width: 100%; margin-top: 1rem;"><i class="fa-solid fa-book-open-reader" aria-hidden="true"></i> Baca Selengkapnya</a>
                                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination" style="margin-top: 1.5rem;">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>" class="page-link <?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Contact section -->
<section id="contact" class="contact-section">
    <div class="card">
        <div class="card-header">
            <h2>Kontak Kami</h2>
        </div>
        <div class="card-body">
            <form class="contact-form" method="post" action="#">
                <div class="form-group">
                    <label class="form-label" for="name">Nama</label>
                    <input id="name" name="name" class="form-control" type="text" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input id="email" name="email" class="form-control" type="email" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="message">Pesan</label>
                    <textarea id="message" name="message" class="form-control" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Kirim Pesan</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>