<?php
//session_start();
require_once "conf/config.php";

// Redirect jika belum login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$error = '';
$success = '';

// Ambil data pengguna saat ini
$query = "SELECT nama, username, email FROM tb_users WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$userData = mysqli_fetch_assoc($result);

// Proses form update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        // Update data profil
        $nama = htmlspecialchars(trim($_POST['nama']));
        $username = htmlspecialchars(trim($_POST['username']));
        $email = htmlspecialchars(trim($_POST['email']));
        
        // Validasi input
        if (empty($nama) || empty($username) || empty($email)) {
            $error = "Semua field harus diisi!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Format email tidak valid!";
        } else {
            // Cek apakah username sudah digunakan oleh user lain
            $query = "SELECT id FROM tb_users WHERE username = ? AND id != ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "si", $username, $userId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $error = "Username sudah digunakan!";
            } else {
                // Cek apakah email sudah digunakan oleh user lain
                $query = "SELECT id FROM tb_users WHERE email = ? AND id != ?";
                $stmt = mysqli_prepare($conn, $query);
                mysqli_stmt_bind_param($stmt, "si", $email, $userId);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_store_result($stmt);
                
                if (mysqli_stmt_num_rows($stmt) > 0) {
                    $error = "Email sudah digunakan!";
                } else {
                    // Update data pengguna
                    $query = "UPDATE tb_users SET nama = ?, username = ?, email = ? WHERE id = ?";
                    $stmt = mysqli_prepare($conn, $query);
                    mysqli_stmt_bind_param($stmt, "sssi", $nama, $username, $email, $userId);
                    
                    if (mysqli_stmt_execute($stmt)) {
                        $success = "Profil berhasil diperbarui!";
                        $_SESSION['username'] = $username;
                        // Refresh data pengguna
                        $userData['nama'] = $nama;
                        $userData['username'] = $username;
                        $userData['email'] = $email;
                    } else {
                        $error = "Gagal memperbarui profil: " . mysqli_error($conn);
                    }
                }
            }
        }
    } elseif (isset($_POST['change_password'])) {
        // Ganti password
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validasi input
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = "Semua field password harus diisi!";
        } elseif ($new_password !== $confirm_password) {
            $error = "Password baru dan konfirmasi password tidak cocok!";
        } elseif (strlen($new_password) < 8) {
            $error = "Password minimal 8 karakter!";
        } else {
            // Verifikasi password saat ini
            $query = "SELECT password FROM tb_users WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "i", $userId);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);
            
            if (password_verify($current_password, $row['password'])) {
                // Update password baru
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $query = "UPDATE tb_users SET password = ? WHERE id = ?";
                $stmt = mysqli_prepare($conn, $query);
                mysqli_stmt_bind_param($stmt, "si", $hashed_password, $userId);
                
                if (mysqli_stmt_execute($stmt)) {
                    $success = "Password berhasil diubah!";
                } else {
                    $error = "Gagal mengubah password: " . mysqli_error($conn);
                }
            } else {
                $error = "Password saat ini salah!";
            }
        }
    } elseif (isset($_POST['delete_account'])) {
        // Hapus akun
        $confirm_password = $_POST['confirm_password_delete'];
        
        // Verifikasi password
        $query = "SELECT password FROM tb_users WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        
        if (password_verify($confirm_password, $row['password'])) {
            // Mulai transaksi
            mysqli_begin_transaction($conn);
            
            try {
                // Hapus data terkait pengguna (sesuaikan dengan struktur database Anda)
                $tables = ['cart', 'coin_cart', 'orders', 'coin_orders', 'tb_users'];
                
                foreach ($tables as $table) {
                    $query = "DELETE FROM $table WHERE user_id = ?";
                    $stmt = mysqli_prepare($conn, $query);
                    mysqli_stmt_bind_param($stmt, "i", $userId);
                    mysqli_stmt_execute($stmt);
                }
                
                // Commit transaksi jika semua query berhasil
                mysqli_commit($conn);
                
                // Logout dan redirect
                session_destroy();
                header('Location: register.php?account_deleted=1');
                exit;
            } catch (Exception $e) {
                // Rollback jika terjadi error
                mysqli_rollback($conn);
                $error = "Gagal menghapus akun: " . $e->getMessage();
            }
        } else {
            $error = "Password salah! Akun tidak dihapus.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna - Roblox Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .profile-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
        }
        .profile-header {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }
        .nav-pills .nav-link.active {
            background-color: #28a745;
        }
        .nav-pills .nav-link {
            color: #28a745;
        }
        .tab-content {
            padding: 20px;
            background-color: white;
            border-radius: 0 0 10px 10px;
        }
        .delete-btn {
            transition: all 0.3s;
        }
        .delete-btn:hover {
            transform: scale(1.02);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="profile-card">
                    <div class="card-header profile-header">
                        <h3 class="mb-0"><i class="fas fa-user-circle me-2"></i>Profil Pengguna</h3>
                    </div>
                    
                    <?php if ($error): ?>
                    <div class="alert alert-danger m-3">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                    <div class="alert alert-success m-3">
                        <i class="fas fa-check-circle me-2"></i><?= $success ?>
                    </div>
                    <?php endif; ?>
                    
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="true">
                                <i class="fas fa-user-edit me-1"></i> Edit Profil
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-password-tab" data-bs-toggle="pill" data-bs-target="#pills-password" type="button" role="tab" aria-controls="pills-password" aria-selected="false">
                                <i class="fas fa-lock me-1"></i> Ganti Password
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-delete-tab" data-bs-toggle="pill" data-bs-target="#pills-delete" type="button" role="tab" aria-controls="pills-delete" aria-selected="false">
                                <i class="fas fa-trash-alt me-1"></i> Hapus Akun
                            </button>
                        </li>
                    </ul>
                    
                    <div class="tab-content" id="pills-tabContent">
                        <!-- Tab Edit Profil -->
                        <div class="tab-pane fade show active" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($userData['nama']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($userData['username']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($userData['email']) ?>" required>
                                </div>
                                <button type="submit" name="update_profile" class="btn btn-success">
                                    <i class="fas fa-save me-1"></i> Simpan Perubahan
                                </button>
                            </form>
                        </div>
                        
                        <!-- Tab Ganti Password -->
                        <div class="tab-pane fade" id="pills-password" role="tabpanel" aria-labelledby="pills-password-tab">
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label for="current_password" class="form-label">Password Saat Ini</label>
                                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                                </div>
                                <div class="mb-3">
                                    <label for="new_password" class="form-label">Password Baru</label>
                                    <input type="password" class="form-control" id="new_password" name="new_password" required>
                                    <small class="text-muted">Minimal 8 karakter</small>
                                </div>
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                </div>
                                <button type="submit" name="change_password" class="btn btn-primary">
                                    <i class="fas fa-key me-1"></i> Ganti Password
                                </button>
                            </form>
                        </div>
                        
                        <!-- Tab Hapus Akun -->
                        <div class="tab-pane fade" id="pills-delete" role="tabpanel" aria-labelledby="pills-delete-tab">
                            <div class="alert alert-danger">
                                <h5><i class="fas fa-exclamation-triangle me-2"></i>Peringatan!</h5>
                                <p>Menghapus akun akan menghapus semua data Anda secara permanen dan tidak dapat dikembalikan. Pastikan Anda telah mencadangkan semua data penting sebelum melanjutkan.</p>
                            </div>
                            
                            <form method="POST" action="" onsubmit="return confirm('Yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan!');">
                                <div class="mb-3">
                                    <label for="confirm_password_delete" class="form-label">Konfirmasi Password</label>
                                    <input type="password" class="form-control" id="confirm_password_delete" name="confirm_password_delete" required>
                                    <small class="text-muted">Masukkan password Anda untuk mengonfirmasi penghapusan akun</small>
                                </div>
                                <button type="submit" name="delete_account" class="btn btn-danger delete-btn">
                                    <i class="fas fa-trash-alt me-1"></i> Hapus Akun Saya
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validasi form sebelum submit
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForm = document.querySelector('form[name="delete_account"]');
            if (deleteForm) {
                deleteForm.addEventListener('submit', function(e) {
                    if (!confirm('Apakah Anda yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan!')) {
                        e.preventDefault();
                    }
                });
            }
            
            // Tampilkan notifikasi jika ada parameter di URL
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('account_deleted')) {
                alert('Akun Anda telah berhasil dihapus. Kami berharap dapat melayani Anda lagi di masa depan.');
            }
        });
    </script>
</body>
</html>