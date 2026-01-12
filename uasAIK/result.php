<?php
require_once 'includes/auth.php';
require_once 'includes/function.php';
require_once 'includes/config.php'; // agar $pdo tersedia

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$result_id = isset($_GET['result_id']) ? intval($_GET['result_id']) : 0;

// Ambil data hasil quiz
$stmt = $pdo->prepare("SELECT r.*, l.display_name as level_name 
                       FROM quiz_results r 
                       JOIN levels l ON r.level_id = l.id 
                       WHERE r.id = ? AND r.user_id = ?");
$stmt->execute([$result_id, $_SESSION['user_id']]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$result) {
    die("Hasil quiz tidak ditemukan.");
}

// Ambil jawaban user
$stmt = $pdo->prepare("SELECT ua.*, q.question, q.correct_option, 
                       q.option1, q.option2, q.option3, q.option4 
                       FROM user_answers ua 
                       JOIN questions q ON ua.question_id = q.id 
                       WHERE ua.quiz_result_id = ? 
                       ORDER BY q.id");
$stmt->execute([$result_id]);
$user_answers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Quiz - Cerdas Muslim</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .result-container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .score {
            font-size: 3rem;
            font-weight: bold;
            text-align: center;
            color: #009688;
        }
        .summary {
            text-align: center;
            margin-bottom: 30px;
        }
        .question {
            padding: 15px;
            margin-bottom: 15px;
            border-left: 5px solid;
            border-radius: 5px;
        }
        .correct {
            border-color: #4CAF50;
            background-color: #e8f5e9;
        }
        .wrong {
            border-color: #f44336;
            background-color: #ffebee;
        }
        .question-title {
            font-weight: bold;
            margin-bottom: 10px;
        }
        .back-btn {
            display: block;
            margin: 30px auto 0;
            padding: 12px 24px;
            background: #009688;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            width: 100%;
            max-width: 300px;
        }
        @media (max-width: 600px) {
            .score { font-size: 2rem; }
            .question { font-size: 0.95rem; }
        }
    </style>
</head>
<body>

<div class="result-container">
    <h2 class="score">Nilai: <?= $result['score'] ?>%</h2>

    <div class="summary">
        <p>Tingkat Kesulitan: <strong><?= htmlspecialchars($result['level_name']) ?></strong></p>
        <p>Total Soal: <?= $result['total_questions'] ?> | Benar: <?= $result['correct_answers'] ?></p>
        <p>Waktu Selesai: <?= date("d M Y, H:i", strtotime($result['completed_at'])) ?></p>
    </div>

    <hr>

    <?php foreach ($user_answers as $row): ?>
        <?php
            $isCorrect = intval($row['selected_option']) === intval($row['correct_option']);
            $cssClass = $isCorrect ? 'correct' : 'wrong';
            $userAnswer = $row['selected_option'] ? htmlspecialchars($row['option' . $row['selected_option']]) : 'Tidak dijawab';
            $correctAnswer = htmlspecialchars($row['option' . $row['correct_option']]);
        ?>
        <div class="question <?= $cssClass ?>">
            <div class="question-title"><?= htmlspecialchars($row['question']) ?></div>
            <p>Jawaban Anda: <strong><?= $userAnswer ?></strong></p>
            <?php if (!$isCorrect): ?>
                <p>Jawaban Benar: <strong><?= $correctAnswer ?></strong></p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <a href="index.php" class="back-btn">Kembali ke Dashboard</a>
</div>

</body>
</html>
