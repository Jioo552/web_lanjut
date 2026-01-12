<?php
require_once __DIR__ . '/config.php';

function getLevels() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM levels");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getQuestionsByLevel($level_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM questions WHERE level_id = ? ORDER BY RAND()");
    $stmt->execute([$level_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function saveQuizResult($user_id, $level_id, $score, $total_questions, $correct_answers) {
    global $pdo;
    
    // Hitung XP berdasarkan level
    $xp = 0;
    switch($level_id) {
        case 1: $xp = XP_EASY * $correct_answers; break;
        case 2: $xp = XP_MEDIUM * $correct_answers; break;
        case 3: $xp = XP_HARD * $correct_answers; break;
    }
    
    // Update XP user
    $stmt = $pdo->prepare("UPDATE users SET xp = xp + ? WHERE id = ?");
    $stmt->execute([$xp, $user_id]);
    
    // Simpan hasil quiz
    $stmt = $pdo->prepare("INSERT INTO quiz_results (user_id, level_id, score, total_questions, correct_answers, xp_earned, completed_at) 
                          VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$user_id, $level_id, $score, $total_questions, $correct_answers, $xp]);
    
    return $pdo->lastInsertId();
}

function saveUserAnswer($quiz_result_id, $question_id, $selected_option) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO user_answers (quiz_result_id, question_id, selected_option) VALUES (?, ?, ?)");
    $stmt->execute([$quiz_result_id, $question_id, $selected_option]);
}

function getUserXP($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT xp FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    return $user ? $user['xp'] : 0;
}

function getLevelProgress($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM quiz_results WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['total'] : 0;
}
?>