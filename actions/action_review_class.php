<?php declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/review.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['erro'] = "Invalid or missing CSRF token.";
        header("Location: ../protected_pages/profile.php?tab=reviews");
        exit();
    }

    $gym_class_id = (int)$_POST['gym_class_id'];
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);

    if ($rating < 1 || $rating > 5 || empty($comment)) {
        $_SESSION['erro'] = "Invalid rating or empty comment.";
        header("Location: ../protected_pages/profile.php?tab=reviews");
        exit();
    }

    try {
        $db = getDatabaseConnection();
        $eligible = Review::getEligibleClassesForUser($db, (int)$_SESSION['user_id']);
        
        $isEligible = false;
        foreach ($eligible as $class) {
            if ((int)$class['id'] === $gym_class_id) {
                $isEligible = true;
                break;
            }
        }

        if ($isEligible) {
            Review::create($db, (int)$_SESSION['user_id'], $gym_class_id, $rating, $comment);
            $_SESSION['mensagem_sucesso'] = "Review submitted successfully!";
        } else {
            $_SESSION['erro'] = "You are not eligible to review this class.";
        }
    } catch (PDOException $e) {
        $_SESSION['erro'] = "Database error: " . $e->getMessage();
    }
}

header("Location: ../protected_pages/profile.php?tab=reviews");
exit();
