<?php
session_start();
include 'db.php';
include 'fungsi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$show_encrypted = true; // Default to showing encrypted
$verification_success = false;

// Check if verification code is submitted
if (isset($_POST['verify_code'])) {
    $stmt = $conn->prepare("SELECT verification_code FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if ($user && $user['verification_code'] === $_POST['verification_code']) {
        $verification_success = true;
        $_SESSION['verified'] = true;
        $show_encrypted = false; // Set to show decrypted after verification
    } else {
        $error = "Kode verifikasi salah";
    }
}

// If already verified, respect the encrypted parameter
if (isset($_SESSION['verified']) && $_SESSION['verified']) {
    $show_encrypted = isset($_GET['encrypted']) && $_GET['encrypted'] == '1';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Chat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary: #075e54;
            --secondary: #128c7e;
            --accent: #25d366;
            --light: #dcf8c6;
            --white: #ffffff;
            --gray: #f0f2f5;
            --dark: #333333;
            --error: #ff4444;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: var(--gray);
            color: var(--dark);
            min-height: 100vh;
        }
        .app-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .app-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .app-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: 600;
        }
        .app-title i {
            font-size: 24px;
        }
        .user-controls {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-weight: bold;
        }
        .logout-btn {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .logout-btn:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }
        .chat-container {
            max-width: 1000px;
            margin: 20px auto;
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .chat-controls {
            padding: 15px;
            background-color: var(--white);
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .toggle-btn {
            padding: 8px 15px;
            background-color: #f0f0f0;
            color: var(--dark);
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }
        .toggle-btn.active {
            background-color: var(--primary);
            color: white;
        }
        .toggle-btn:hover:not(.active) {
            background-color: #e0e0e0;
        }
        .chat-messages {
            padding: 20px;
            flex-grow: 1;
            overflow-y: auto;
            background-color: var(--gray);
            display: flex;
            flex-direction: column;
            gap: 15px;
            background-image: url('https://web.whatsapp.com/img/bg-chat-tile-light_a4be512e7195b6b733d9110b408f075d.png');
            background-repeat: repeat;
        }
        .message {
            padding: 12px 16px;
            border-radius: 15px;
            max-width: 70%;
            position: relative;
            word-wrap: break-word;
            line-height: 1.4;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.3s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .message.left {
            align-self: flex-start;
            background-color: var(--white);
            border-top-left-radius: 5px;
        }
        .message.right {
            align-self: flex-end;
            background: linear-gradient(135deg, var(--light), #c5f7a8);
            border-top-right-radius: 5px;
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 5px;
        }
        .sender-name {
            font-weight: 600;
            color: var(--primary);
        }
        .message-time {
            font-size: 12px;
            color: #666;
            margin-left: 10px;
        }
        .message-content {
            margin-bottom: 5px;
        }
        .message-footer {
            font-size: 12px;
            color: #666;
            text-align: right;
        }
        .message-form {
            padding: 20px;
            background-color: var(--white);
            border-top: 1px solid #e0e0e0;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--primary);
            font-weight: 500;
        }
        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        .form-input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(7, 94, 84, 0.1);
        }
        textarea.form-input {
            min-height: 100px;
            resize: vertical;
        }
        .submit-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .submit-btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        .submit-btn:active {
            transform: translateY(0);
        }
        @media (max-width: 768px) {
            .chat-container {
                margin: 0;
                border-radius: 0;
                min-height: 100vh;
            }
            .message {
                max-width: 85%;
            }
        }
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--secondary);
        }
        .notification {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #25d366;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 1000;
            max-width: 80%;
            text-align: center;
        }
        .verification-form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin: 20px auto;
            max-width: 500px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 100%;
        }
        .verification-form h3 {
            margin-bottom: 15px;
            color: var(--primary);
            text-align: center;
        }
        .error {
            color: var(--error);
            text-align: center;
            margin-bottom: 15px;
            padding: 10px;
            background-color: rgba(255, 68, 68, 0.1);
            border-radius: 5px;
            border-left: 4px solid var(--error);
        }
    </style>
</head>
<body>
    <?php
    if (isset($_SESSION['registration_success'])) {
        echo '<div class="notification">'.$_SESSION['registration_success'].'</div>';
        unset($_SESSION['registration_success']);
    }
    ?>
    <div class="app-container">
        <div class="app-header">
            <div class="app-title">
                <i class="fas fa-comment-dots"></i>
                <span>Secure Chat</span>
            </div>
            <div class="user-controls">
                <div class="user-info">
                    <div class="user-avatar"><?= strtoupper(substr($_SESSION['username'], 0, 1)) ?></div>
                    <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
        
        <div class="chat-container">
            <div class="chat-controls">
                <?php if (isset($_SESSION['verified']) && $_SESSION['verified']): ?>
                    <a href="?encrypted=0" class="toggle-btn <?= !$show_encrypted ? 'active' : '' ?>">
                        <i class="fas fa-lock-open"></i>
                        <span>Tampilkan Pesan</span>
                    </a>
                    <a href="?encrypted=1" class="toggle-btn <?= $show_encrypted ? 'active' : '' ?>">
                        <i class="fas fa-lock"></i>
                        <span>Tampilkan Enkripsi</span>
                    </a>
                <?php else: ?>
                    <div class="verification-form">
                        <h3>Verifikasi Kode</h3>
                        <?php if (isset($error)): ?>
                            <div class="error"><?= $error ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="form-group">
                                <label for="verification_code">Masukkan Kode Verifikasi</label>
                                <input type="text" id="verification_code" name="verification_code" class="form-input" required>
                                <small>Kode verifikasi dikirim saat registrasi</small>
                            </div>
                            <button type="submit" name="verify_code" class="submit-btn">Verifikasi</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="chat-messages">
                <?php
                $result = $conn->query("SELECT chat.*, users.username FROM chat JOIN users ON chat.user_id = users.id ORDER BY chat.id ASC");
                while ($row = $result->fetch_assoc()) {
                    $dekripsi = caesar_decrypt($row['pesan']);
                    $posisi = ($row['user_id'] == $_SESSION['user_id']) ? 'right' : 'left';
                    // Tampilkan pesan terenkripsi jika belum terverifikasi atau jika mode enkripsi dipilih
                    $displayText = (isset($_SESSION['verified']) && $_SESSION['verified'] && !$show_encrypted) ? $dekripsi : $row['pesan'];
                    $infoText = ""; // Kosongkan info text
                    
                    echo "<div class='message $posisi'>
                        <div class='message-header'>
                            <span class='sender-name'>{$row['pengirim']}</span>
                            <span class='message-time'>{$row['waktu']}</span>
                        </div>
                        <div class='message-content'>$displayText</div>
                        <div class='message-footer'>$infoText</div>
                    </div>";
                }
                ?>
            </div>
            
            <form method="post" action="proses_kirim.php" class="message-form">
                <div class="form-group">
                    <label for="pengirim">Nama Pengirim</label>
                    <input type="text" id="pengirim" name="pengirim" class="form-input" placeholder="Masukkan nama Anda" required>
                </div>
                <div class="form-group">
                    <label for="pesan">Pesan</label>
                    <textarea id="pesan" name="pesan" class="form-input" rows="3" placeholder="Ketik pesan Anda..." required></textarea>
                </div>
                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i>
                    <span>Kirim Pesan</span>
                </button>
            </form>
        </div>
    </div>
    <script src="chat.js"></script>
    <script>
        // Hapus notifikasi setelah 5 detik
        setTimeout(() => {
            const notification = document.querySelector('.notification');
            if (notification) {
                notification.style.opacity = '0';
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
    </script>
</body>
</html>