<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
redirectIfNotAdmin();

$database = new Database();
$db = $database->getConnection();

$error = '';
$success = '';
$user = ['id' => '', 'username' => '', 'email' => '', 'role' => 'user'];

// Jika edit, ambil data user
if (isset($_GET['id'])) {
    $query = "SELECT * FROM users WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    
    if ($stmt->rowCount() == 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        header("Location: users.php");
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $role = sanitize($_POST['role']);
    $password = $_POST['password'];
    
    // Validasi
    if (empty($username) || empty($email) || empty($role)) {
        $error = 'Username, email, dan role harus diisi!';
    } else {
        // Cek username sudah ada (kecuali untuk user yang sama)
        $query = "SELECT id FROM users WHERE username = :username AND id != :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $error = 'Username sudah digunakan!';
        } else {
            // Cek email sudah ada (kecuali untuk user yang sama)
            $query = "SELECT id FROM users WHERE email = :email AND id != :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $error = 'Email sudah digunakan!';
            } else {
                // Update user
                if (!empty($password)) {
                    // Jika password diisi, update password juga
                    if (strlen($password) < 6) {
                        $error = 'Password minimal 6 karakter!';
                    } else {
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                        $query = "UPDATE users SET username = :username, email = :email, role = :role, password = :password, updated_at = NOW() WHERE id = :id";
                        $stmt = $db->prepare($query);
                        $stmt->bindParam(':password', $hashed_password);
                    }
                } else {
                    // Jika password tidak diisi, jangan update password
                    $query = "UPDATE users SET username = :username, email = :email, role = :role, updated_at = NOW() WHERE id = :id";
                    $stmt = $db->prepare($query);
                }
                
                if (empty($error)) {
                    $stmt->bindParam(':username', $username);
                    $stmt->bindParam(':email', $email);
                    $stmt->bindParam(':role', $role);
                    $stmt->bindParam(':id', $id);
                    
                    if ($stmt->execute()) {
                        $success = 'Data user berhasil diupdate!';
                        header("refresh:2;url=users.php");
                    } else {
                        $error = 'Terjadi kesalahan saat mengupdate user!';
                    }
                }
            }
        }
    }
    
    // Update data form jika error
    $user = [
        'id' => $id,
        'username' => $username,
        'email' => $email,
        'role' => $role
    ];
}
?>

<?php include '../includes/header.php'; ?>

<div class="card" style="max-width: 600px; margin: 2rem auto;">
    <div class="card-header">
        <h2 style="margin: 0;">Edit User</h2>
    </div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
            
            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" 
                       value="<?php echo $user['username']; ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" 
                       value="<?php echo $user['email']; ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="role">Role</label>
                <select class="form-control" id="role" name="role" required>
                    <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                    <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password">Password Baru (opsional)</label>
                <input type="password" class="form-control" id="password" name="password" 
                       placeholder="Kosongkan jika tidak ingin mengubah password">
                <small style="color: #6b7280; font-size: 0.875rem;">
                    Minimal 6 karakter. Kosongkan jika tidak ingin mengubah password.
                </small>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Update User</button>
                <a href="users.php" class="btn btn-warning">Kembali</a>
            </div>
        </form>
        
        <?php if ($user['id']): ?>
            <div style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid var(--gray-light);">
                <h4 style="margin-bottom: 1rem;">Informasi User</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <strong>ID User:</strong> <?php echo $user['id']; ?>
                    </div>
                    <div>
                        <strong>Tanggal Daftar:</strong> 
                        <?php 
                        $query = "SELECT created_at FROM users WHERE id = :id";
                        $stmt = $db->prepare($query);
                        $stmt->bindParam(':id', $user['id']);
                        $stmt->execute();
                        $user_info = $stmt->fetch(PDO::FETCH_ASSOC);
                        echo date('d M Y H:i', strtotime($user_info['created_at']));
                        ?>
                    </div>
                </div>
                
                <div style="margin-top: 1rem;">
                    <strong>Total Postingan:</strong> 
                    <?php 
                    $query = "SELECT COUNT(*) as total_posts FROM posts WHERE user_id = :user_id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':user_id', $user['id']);
                    $stmt->execute();
                    $post_count = $stmt->fetch(PDO::FETCH_ASSOC);
                    echo $post_count['total_posts'];
                    ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>