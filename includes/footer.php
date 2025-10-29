    </main>
    
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-col footer-brand-col">
                    <p class="footer-brand">DreamConnect</p>
                    <p class="muted">Menghubungkan ide dan mimpi melalui tulisan dan cerita.</p>
                    <div class="footer-socials">
                        <a href="https://instagram.com/nblalfaaar/" target="_blank" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=rnabilahalfa@gmail.com" aria-label="Email"><i class="fa-solid fa-envelope"></i></a>
                    </div>
                </div>

                <div class="footer-col footer-links-col">
                    <h4>Tautan Cepat</h4>
                    <ul>
                        <li><a href="<?php echo BASE_URL; ?>/index.php">Beranda</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/user/all_posts.php">Semua Postingan</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/auth/login.php">Masuk</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/auth/register.php">Daftar</a></li>
                    </ul>
                </div>

                <div class="footer-col footer-news-col">
                    <h4>Kontak & Email</h4>
                    <p class="muted">Butuh bantuan atau ingin berkolaborasi? Tinggalkan emailmu.</p>
                    <form class="footer-newsletter" method="POST" action="#" onsubmit="alert('Terima kasih! (Dummy)'); return false;">
                        <input type="email" name="newsletter_email" placeholder="email@contoh.com" required class="form-control">
                        <button class="btn btn-primary btn-sm" type="submit">Ikuti</button>
                    </form>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> DreamConnect. Semua hak dilindungi undang-undang.</p>
            </div>
        </div>
    </footer>
    
    <!-- Scroll to top button -->
    <button class="scroll-to-top" aria-label="Scroll to top"><i class="fa-solid fa-arrow-up" aria-hidden="true"></i></button>
    
    <?php require_once __DIR__ . '/../config/app.php'; ?>
    <script src="<?php echo asset('assets/js/script.js'); ?>"></script>
</body>
</html>