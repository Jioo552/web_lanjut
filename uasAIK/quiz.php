<?php
require_once 'includes/auth.php';
require_once 'includes/function.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$level_id = isset($_GET['level_id']) ? intval($_GET['level_id']) : 0;
$questions = getQuestionsByLevel($level_id);

if (empty($questions)) {
    die("Tidak ada soal untuk level ini.");
}

// Saat disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_answers = $_POST['answers'];
    $correct_answers = 0;

   // Di bagian pengecekan jawaban, ubah menjadi:
foreach ($questions as $index => $question) {
    $selected_option = isset($user_answers[$index]) ? intval($user_answers[$index]) : 0;
    $correct_option = intval($question['correct_option']);
    
    // Pastikan opsi yang dipilih valid (1-4)
    if ($selected_option >= 1 && $selected_option <= 4) {
        if ($selected_option === $correct_option) {
            $correct_answers++;
        }
    }
}

    $total_questions = count($questions);
    $score = round(($correct_answers / $total_questions) * 100);
    $quiz_result_id = saveQuizResult($_SESSION['user_id'], $level_id, $score, $total_questions, $correct_answers);

    foreach ($questions as $index => $question) {
        $selected_option = isset($user_answers[$index]) ? intval($user_answers[$index]) : 0;
        saveUserAnswer($quiz_result_id, $question['id'], $selected_option);
    }

    header("Location: result.php?result_id=$quiz_result_id");
    exit;
}

require_once 'includes/header.php';
?>

<link rel="stylesheet" href="assets/css/style.css">
<style>
    .quiz-screen {
        background: #fdfdfd;
        max-width: 100%;
        margin: 1rem auto;
        padding: 1rem;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    @media (min-width: 768px) {
        .quiz-screen {
            max-width: 700px;
            padding: 2rem;
            margin: 2rem auto;
        }
    }
    
    .question-text {
        font-size: 1.1rem;
        padding: 15px;
        margin: 15px 0;
    }
    
    .option {
        padding: 15px;
    }
    
    .navigation {
        flex-wrap: wrap;
    }
    
    .navigation .btn {
        flex: 1;
        min-width: auto;
        margin: 5px;
    }
</style>

<div class="screen quiz-screen active">
    <h2>Quiz Islam dan Kemuhammadiyahan</h2>
    <p>Jawablah pertanyaan berikut dengan benar.</p>

    <form id="quizForm" method="POST">
        <?php foreach ($questions as $index => $question): ?>
            <div class="question-section" data-index="<?= $index ?>" <?= $index > 0 ? 'style="display:none;"' : '' ?>>
                <div class="question-text"><?= htmlspecialchars($question['question']) ?></div>
                <div class="options">
                    <?php for ($i = 1; $i <= 4; $i++): ?>
                        <div class="option">
                            <input type="radio" name="answers[<?= $index ?>]" id="q<?= $index ?>_option<?= $i ?>" value="<?= $i ?>" required>
                            <label for="q<?= $index ?>_option<?= $i ?>"><?= htmlspecialchars($question["option$i"]) ?></label>
                        </div>
                    <?php endfor; ?>
                </div>
                <div class="navigation">
                    <?php if ($index > 0): ?>
                        <button type="button" class="btn btn-outline prev-btn">Sebelumnya</button>
                    <?php endif; ?>
                    <?php if ($index < count($questions) - 1): ?>
                        <button type="button" class="btn next-btn">Berikutnya</button>
                    <?php else: ?>
                        <button type="submit" class="btn">Selesai</button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sections = document.querySelectorAll('.question-section');
    const nextButtons = document.querySelectorAll('.next-btn');
    const prevButtons = document.querySelectorAll('.prev-btn');

    nextButtons.forEach((btn, idx) => {
        btn.addEventListener('click', () => {
            sections[idx].style.display = 'none';
            sections[idx + 1].style.display = 'block';
        });
    });

    prevButtons.forEach((btn, idx) => {
        btn.addEventListener('click', () => {
            sections[idx + 1].style.display = 'none';
            sections[idx].style.display = 'block';
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
