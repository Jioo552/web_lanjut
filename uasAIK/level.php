<?php
require_once 'includes/auth.php';
require_once 'includes/function.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$levels = getLevels();
$user_xp = getUserXP($_SESSION['user_id']);
$completed_quizzes = getLevelProgress($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Level - Quiz Islam dan Kemuhammadiyahan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="user-profile">
                <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                <span class="xp"><i class="fas fa-star"></i> <?= $user_xp ?> XP</span>
            </div>
            <div class="logo">
                <img src="assets/images/logo.png" alt="Logo Muhammadiyah">
            </div>
            <h1>Quiz Islam dan Kemuhammadiyahan</h1>
            <p>Uji pengetahuan Anda tentang Islam dan organisasi Muhammadiyah</p>
        </div>
        
        <div class="content">
            <div class="screen level-screen active">
                <h2>Pilih Tingkat Kesulitan</h2>
                <p>Silakan pilih tingkat kesulitan quiz yang ingin Anda ikuti</p>
                
                <div class="stats">
                    <div class="stat-item">
                        <i class="fas fa-trophy"></i>
                        <span>Quiz Diselesaikan: <?= $completed_quizzes ?></span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-star"></i>
                        <span>Total XP: <?= $user_xp ?></span>
                    </div>
                </div>
                
                <div class="level-cards">
                    <?php foreach ($levels as $level): ?>
                        <div class="level-card <?= $level['name'] ?>" data-level="<?= $level['id'] ?>">
                            <div class="level-badge">
                                <?php 
                                if ($level['name'] == 'easy') echo '10 XP per soal';
                                elseif ($level['name'] == 'medium') echo '20 XP per soal';
                                else echo '30 XP per soal';
                                ?>
                            </div>
                            <div class="level-icon">
                                <?php 
                                if ($level['name'] == 'easy') echo '<i class="fas fa-seedling"></i>';
                                elseif ($level['name'] == 'medium') echo '<i class="fas fa-leaf"></i>';
                                else echo '<i class="fas fa-tree"></i>';
                                ?>
                            </div>
                            <h3><?= htmlspecialchars($level['display_name']) ?></h3>
                            <p><?= htmlspecialchars($level['description']) ?></p>
                            <div class="level-xp">
                                <i class="fas fa-star"></i> 
                                <?= ($level['name'] == 'easy' ? '10' : ($level['name'] == 'medium' ? '20' : '30')) ?> XP per jawaban benar
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="actions">
                    <button class="btn btn-outline" id="logoutBtn">Logout</button>
                    <a href="result.php" class="btn btn-secondary">Lihat Hasil Sebelumnya</a>
                </div>
            </div>
        </div>
        
        <div class="footer">
            © <?= date('Y') ?> Quiz Islam dan Kemuhammadiyahan | Muhammadiyah Education
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
    <script>
        document.querySelectorAll('.level-card').forEach(card => {
            card.addEventListener('click', () => {
                const levelId = card.dataset.level;
                window.location.href = `quiz.php?level_id=${levelId}`;
            });
        });
        
        document.getElementById('logoutBtn').addEventListener('click', () => {
            window.location.href = 'logout.php';
        });
    </script>
</body>
</html>