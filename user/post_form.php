<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
redirectIfNotLoggedIn();

$database = new Database();
$db = $database->getConnection();

$error = '';
$success = '';
$post = ['id' => '', 'title' => '', 'content' => '', 'image' => ''];

// Determine where to redirect after actions (user or admin context)
$redirectTo = isAdmin() ? '../admin/posts.php' : 'posts.php';

// Jika edit, ambil data postingan
if (isset($_GET['id'])) {
    if (isAdmin()) {
        // Admin dapat mengedit postingan siapa saja
        $query = "SELECT * FROM posts WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $_GET['id']);
    } else {
        // Regular user hanya dapat mengedit postingan miliknya
        $query = "SELECT * FROM posts WHERE id = :id AND user_id = :user_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $_GET['id']);
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
    }
    $stmt->execute();

    if ($stmt->rowCount() == 1) {
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        header("Location: " . $redirectTo);
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $content = sanitize($_POST['content']);
    $user_id = $_SESSION['user_id'];
    
    if (empty($title) || empty($content)) {
        $error = 'Judul dan konten harus diisi!';
    } else {
        // Handle file upload
        $image = $post['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $file_type = $_FILES['image']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $image = uniqid() . '.' . $extension;
                $upload_path = '../uploads/' . $image;
                
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $error = 'Gagal mengupload gambar!';
                }
            } else {
                $error = 'Hanya file JPEG, PNG, dan GIF yang diizinkan!';
            }
        }
        
        if (empty($error)) {
            if (isset($_POST['id']) && !empty($_POST['id'])) {
                // Update postingan
                if (isAdmin()) {
                    // Admin dapat mengupdate tanpa memeriksa user_id
                    $query = "UPDATE posts SET title = :title, content = :content, image = :image, updated_at = NOW() WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $_POST['id']);
                } else {
                    // Regular user hanya dapat mengupdate postingan miliknya
                    $query = "UPDATE posts SET title = :title, content = :content, image = :image, updated_at = NOW() WHERE id = :id AND user_id = :user_id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $_POST['id']);
                    $stmt->bindParam(':user_id', $user_id);
                }
            } else {
                // Insert postingan baru
                $query = "INSERT INTO posts (title, content, image, user_id) VALUES (:title, :content, :image, :user_id)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':user_id', $user_id);
            }
            
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':image', $image);
            
            if ($stmt->execute()) {
                $success = isset($_POST['id']) ? 'Postingan berhasil diupdate!' : 'Postingan berhasil dibuat!';
                header("refresh:2;url=" . $redirectTo);
            } else {
                $error = 'Terjadi kesalahan!';
            }
        }
    }
    
    // Update data form jika error
    $post = [
        'id' => $_POST['id'] ?? '',
        'title' => $title,
        'content' => $content,
        'image' => $image
    ];
}
?>

<?php include '../includes/header.php'; ?>

<div class="card" style="max-width: 800px; margin: 2rem auto;">
    <div class="card-header">
        <h2 style="margin: 0;"><?php echo isset($_GET['id']) ? 'Edit Postingan' : 'Tambah Postingan Baru'; ?></h2>
    </div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
            
            <div class="form-group">
                <label class="form-label" for="title">Judul Postingan</label>
                <input type="text" class="form-control" id="title" name="title" value="<?php echo $post['title']; ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="content">Konten</label>
                <textarea class="form-control" id="content" name="content" rows="10" required><?php echo $post['content']; ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="image">Gambar (opsional)</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                <?php if ($post['image']): ?>
                    <div style="margin-top: 0.5rem;">
                        <img src="../uploads/<?php echo $post['image']; ?>" alt="Current image" style="max-width: 200px; border-radius: 8px;">
                        <p style="font-size: 0.875rem; color: #6b7280;">Gambar saat ini</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="posts.php" class="btn btn-warning">Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>