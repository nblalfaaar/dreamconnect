<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DreamConnect - Connect Your Dreams</title>
    <?php require_once __DIR__ . '/../config/app.php'; ?>
    <link rel="stylesheet" href="<?php echo asset('assets/css/style.css'); ?>">
    <!-- Font Awesome (CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="<?php echo BASE_URL; ?>/index.php">DreamConnect</a>
            </div>
            <button class="nav-toggle" aria-label="Toggle navigation"><i class="fa-solid fa-bars"></i></button>
            <div class="nav-menu">
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <a href="<?php echo BASE_URL; ?>/admin/index.php" class="nav-link"><i class="fa-solid fa-user-shield" aria-hidden="true"></i> Dashboard Admin</a>
                        <a href="<?php echo BASE_URL; ?>/admin/users.php" class="nav-link"><i class="fa-solid fa-users" aria-hidden="true"></i> Kelola User</a>
                        <a href="<?php echo BASE_URL; ?>/admin/posts.php" class="nav-link"><i class="fa-solid fa-file-lines" aria-hidden="true"></i> Kelola Postingan</a>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>/user/index.php" class="nav-link"><i class="fa-solid fa-tachometer-alt" aria-hidden="true"></i> Dashboard</a>
                        <a href="<?php echo BASE_URL; ?>/user/all_posts.php" class="nav-link"><i class="fa-solid fa-list" aria-hidden="true"></i> Semua Postingan</a>
                        <a href="<?php echo BASE_URL; ?>/user/posts.php" class="nav-link"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Postingan Saya</a>
                    <?php endif; ?>
                    <span class="nav-user"><i class="fa-solid fa-user-circle" aria-hidden="true"></i> Halo, <?php echo $_SESSION['username']; ?></span>
                    <a href="<?php echo BASE_URL; ?>/auth/logout.php" class="nav-link logout"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Keluar</a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>/auth/login.php" class="nav-link">Masuk</a>
                    <a href="<?php echo BASE_URL; ?>/auth/register.php" class="nav-link">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="main-content">