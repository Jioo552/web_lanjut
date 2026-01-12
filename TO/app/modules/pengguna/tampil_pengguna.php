<?php
//session_start();
require_once "conf/config.php";

// Cek apakah user adalah admin
if ($_SESSION['user_role'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}

// Ambil semua pengguna
$query = "SELECT * FROM tb_users";
$result = db_query($query);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title">Manajemen Pengguna</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td>
                        <span class="badge <?= $user['role'] === 'admin' ? 'bg-success' : 'bg-primary' ?>">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="?module=ubah_role&id=<?= $user['id'] ?>" 
                           class="btn btn-sm btn-warning">Ubah Role</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>