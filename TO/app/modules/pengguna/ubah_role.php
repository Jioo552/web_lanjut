<?php
//session_start();
require_once "conf/config.php";

// Cek apakah user adalah admin
if ($_SESSION['user_role'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}

$user_id = intval($_GET['id']);

// Proses update role
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_role = $_POST['role'];
    
    $query = "UPDATE tb_users SET role = ? WHERE id = ?";
    $stmt = db_prepare($query);
    mysqli_stmt_bind_param($stmt, "si", $new_role, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        header('Location: ?module=pengguna&status=success');
        exit;
    } else {
        $error = "Gagal mengupdate role pengguna.";
    }
}

// Ambil data pengguna
$query = "SELECT * FROM tb_users WHERE id = ?";
$stmt = db_prepare($query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user) {
    echo "Pengguna tidak ditemukan";
    exit;
}
?>

<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header bg-warning">
                <h3 class="card-title">Ubah Role Pengguna</h3>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <div class="mb-4">
                    <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                    <p><strong>Role Saat Ini:</strong> 
                        <span class="badge <?= $user['role'] === 'admin' ? 'bg-success' : 'bg-primary' ?>">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </p>
                </div>
                
                <form method="POST">
                    <div class="form-group">
                        <label>Role Baru</label>
                        <select name="role" class="form-control" required>
                            <option value="customer" <?= $user['role'] == 'customer' ? 'selected' : '' ?>>Customer</option>
                            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="?module=pengguna" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>